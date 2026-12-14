<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Monospaced\DesignSystem\Status;
use Tests\TestCase;

/**
 * Design-system behavior that used to be checked through the old demo pages, now checked on
 * the components themselves. Where a request matters (validation errors and old input after a
 * failed submit, flashed toasts, sorting from the query string), each test registers a small
 * route that renders the markup it needs.
 */
class ComponentStateTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    /** A GET route in the web middleware group (sessions, $errors, old()) that renders $blade */
    private function page(string $blade): string
    {
        $uri = '/_test/'.md5($blade);
        Route::middleware('web')->get($uri, fn () => Blade::render($blade));

        return $uri;
    }

    public function test_form_control_ties_label_hint_and_input_together(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.form-control label="Email" name="email" hint="For the confirmation."><x-ui.text-input type="email" /></x-ui.form-control>'));

        $this->assertStringContainsString('for="email"', $html);
        $this->assertStringContainsString('id="email" name="email"', $html);
        $this->assertStringContainsString('aria-describedby="email-hint"', $html);
    }

    public function test_choice_groups_render_as_fieldsets_with_generated_ids(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.choice-group label="Add-ons" name="c_addons">
                <x-ui.checkbox value="treatment" label="Treatment" />
            </x-ui.choice-group>
            <x-ui.choice-group label="Notify me" name="t_notify">
                <x-ui.toggle value="sms" label="By text" />
            </x-ui.choice-group>
        BLADE));

        $this->assertStringContainsString('<fieldset', $html);
        $this->assertStringContainsString('id="c_addons-treatment" name="c_addons[]" value="treatment"', $html);
        $this->assertStringContainsString('id="t_notify-sms" name="t_notify[]"', $html);
        $this->assertStringContainsString('role="switch"', $html);
    }

    public function test_a_standalone_error_is_shown_not_leaked_as_an_attribute(): void
    {
        $html = Blade::render('<x-ui.checkbox name="c_terms" label="I agree" error="Accept the policy to book." />');

        $this->assertStringContainsString('id="c_terms-error"', $html);
        $this->assertStringNotContainsString('error="Accept', $html);
    }

    public function test_after_a_failed_submit_every_field_shows_its_error_and_keeps_what_was_picked(): void
    {
        $uri = $this->page(<<<'BLADE'
            <x-ui.form-control label="Name" name="name"><x-ui.text-input /></x-ui.form-control>
            <x-ui.form-control label="Client" name="client">
                <x-ui.combobox source="/combobox/clients" />
            </x-ui.form-control>
            <x-ui.form-control label="Service" name="service">
                <x-ui.combobox :options="['cut' => 'Haircut', 'color' => 'Color']" />
            </x-ui.form-control>
            <x-ui.form-control label="Date" name="date"><x-ui.date-picker /></x-ui.form-control>
            <x-ui.time-slots label="Time" name="booking_time" :slots="['09:30', '10:15', '11:00']" />
            <x-ui.choice-group label="Add-ons" name="addons">
                <x-ui.checkbox value="Gloss" label="Gloss" />
                <x-ui.checkbox value="Toner" label="Toner" />
            </x-ui.choice-group>
            <x-ui.toggle name="reminders" label="Text me a reminder" checked />
        BLADE);

        $html = $this->flatten($this->withSession(['_old_input' => [
            'name' => '', 'client' => '15', 'client_label' => 'María José Rivera', 'service' => 'color',
            'date' => '2026-12-13', 'booking_time' => '10:15', 'addons' => ['Gloss'],
        ], 'errors' => (new ViewErrorBag)->put('default', new MessageBag([
            // in the session, as a failed validation leaves them: the web middleware shares them
            'name' => 'Tell us your name.',
            'date' => 'We’re closed Sundays. Pick another day.',
        ]))])->get($uri)->assertOk()->getContent());

        foreach (['name', 'date'] as $field) {
            $this->assertStringContainsString("id=\"{$field}-error\"", $html);
        }
        $this->assertStringContainsString('Tell us your name.', $html);
        $this->assertStringContainsString('We’re closed Sundays. Pick another day.', $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
        // A server-searched client comes back with its label; a static option finds its own
        $this->assertStringContainsString('value="María José Rivera"', $html);
        $this->assertStringContainsString('name="client" value="15"', $html);
        $this->assertStringContainsString('name="service" value="color"', $html);
        $this->assertMatchesRegularExpression('/id="service"[^>]*value="Color"/', $html);
        // The date picker shows the day that was chosen, and the time comes back picked
        $this->assertStringContainsString('<span class="date-picker__value">Sun, Dec 13, 2026</span>', $html);
        $this->assertMatchesRegularExpression('/name="booking_time" value="10:15"\s+checked/', $html);
        // The ticked add-on is still ticked, the other isn't
        $this->assertMatchesRegularExpression('/id="addons-gloss"[^>]*checked/', $html);
        $this->assertDoesNotMatchRegularExpression('/id="addons-toner"[^>]*checked/', $html);
        // The toggle was off in the submission (absent), so it stays off despite its default
        $this->assertDoesNotMatchRegularExpression('/id="reminders"[^>]*checked/', $html);
    }

    public function test_banners_use_the_right_live_region_role(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.banner>Heads up.</x-ui.banner>
            <x-ui.banner variant="danger" title="Couldn't save" dismissible dismiss-key="feedback-demo-remembered">Try again.</x-ui.banner>
        BLADE));

        $this->assertStringContainsString('class="banner banner--info" role="status"', $html);
        $this->assertStringContainsString('class="banner banner--danger" role="alert"', $html);
        $this->assertStringContainsString('data-dismiss-key="feedback-demo-remembered"', $html);
        $this->assertStringContainsString('data-dismiss="banner"', $html);
    }

    public function test_the_toaster_is_one_polite_region_and_hands_flashed_toasts_to_the_page(): void
    {
        $uri = $this->page('<x-ui.toaster />');

        $html = $this->get($uri)->getContent();
        $this->assertSame(1, substr_count($html, 'id="toaster"'));
        $this->assertStringContainsString('aria-live="polite"', $html);
        $this->assertStringNotContainsString('id="toast-initial"', $html);

        $this->withSession(['toast' => 'Settings saved'])->get($uri)
            ->assertSee('[{"message":"Settings saved"}]', false);

        $this->withSession(['toast' => ['message' => 'Booking cancelled', 'variant' => 'danger']])->get($uri)
            ->assertSee('id="toast-initial"', false)
            ->assertSee('"variant":"danger"', false);
    }

    public function test_dialogs_are_named_and_wired_to_their_buttons(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.button command="show-modal" commandfor="cancel-appointment">Cancel</x-ui.button>
            <x-ui.dialog id="cancel-appointment" title="Cancel this appointment?" description="Ana will be told.">
                <x-slot:footer>
                    <x-ui.button command="close" commandfor="cancel-appointment">Keep it</x-ui.button>
                </x-slot:footer>
            </x-ui.dialog>
        BLADE));

        $this->assertStringContainsString('<dialog id="cancel-appointment"', $html);
        $this->assertStringContainsString('aria-labelledby="cancel-appointment-title"', $html);
        $this->assertStringContainsString('aria-describedby="cancel-appointment-description"', $html);
        $this->assertStringContainsString('closedby="any"', $html);
        $this->assertStringContainsString('command="show-modal" commandfor="cancel-appointment"', $html);
        $this->assertStringContainsString('command="close" commandfor="cancel-appointment"', $html);
        $this->assertStringNotContainsString('data-open', $html);
    }

    public function test_menus_are_popovers_with_menu_items(): void
    {
        $html = html_entity_decode($this->flatten(Blade::render(<<<'BLADE'
            <x-ui.icon-button aria-label="Actions" popovertarget="appt-1-menu"><x-icon.dots /></x-ui.icon-button>
            <x-ui.menu id="appt-1-menu" label="Actions">
                <x-ui.menu-item onclick="toast('Reminder sent to Maria Lopez')">Send reminder</x-ui.menu-item>
                <x-ui.menu-item disabled>Refund</x-ui.menu-item>
            </x-ui.menu>
        BLADE)), ENT_QUOTES);

        $this->assertStringContainsString('id="appt-1-menu" popover role="menu"', $html);
        $this->assertStringContainsString('popovertarget="appt-1-menu"', $html);
        $this->assertStringContainsString('role="menuitem" tabindex="-1"', $html);
        $this->assertStringContainsString('aria-disabled="true"', $html);
        $this->assertStringContainsString("toast('Reminder sent to Maria Lopez')", $html);
    }

    public function test_sortable_headers_link_to_the_next_direction_and_announce_the_current_one(): void
    {
        $uri = $this->page('<table><tr><x-ui.th sort="price" numeric>Price</x-ui.th><x-ui.th sort="client">Client</x-ui.th></tr></table>');

        $html = html_entity_decode($this->flatten($this->get($uri.'?sort=price&dir=asc')->getContent()));

        $this->assertMatchesRegularExpression('/<th scope="col" class="is-numeric" aria-sort="ascending"\s*>\s*<a class="th-sort" href="[^"]*sort=price&dir=desc/', $html);
        $this->assertStringContainsString('aria-sort="none"', $html);
    }

    public function test_avatars_have_initials_a_stable_tint_and_a_name(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.avatar name="Ana Reyes" size="large" status="available" />
            <x-ui.avatar name="Maria Lopez" />
            <x-ui.avatar name="Maria Lopez" size="small" decorative />
        BLADE));

        $this->assertMatchesRegularExpression('/class="avatar avatar--large avatar--tint-\d" role="img" aria-label="Ana Reyes, available"/', $html);
        $this->assertStringContainsString('<span aria-hidden="true">ML</span>', $html);
        preg_match_all('/avatar--tint-(\d)" (?:role="img" aria-label|aria-hidden="true")[^>]*>\s*<span aria-hidden="true">ML</', $html, $m);
        $this->assertCount(2, $m[1]);
        $this->assertCount(1, array_unique($m[1]), 'Maria Lopez should get the same tint everywhere');
    }

    public function test_badges_carry_their_meaning_in_words(): void
    {
        $html = Blade::render('<x-ui.badge variant="success" dot>Confirmed</x-ui.badge>');

        $this->assertStringContainsString('class="badge badge--success"', $html);
        $this->assertStringContainsString('class="badge__dot"', $html);
        $this->assertStringContainsString('Confirmed', $html);
    }

    public function test_assets_load_from_the_package_with_content_hashes(): void
    {
        $html = Blade::render('<x-ui.assets />');

        foreach (['tokens', 'base', 'button', 'form', 'choice', 'feedback', 'overlay', 'data'] as $css) {
            $this->assertMatchesRegularExpression("#/design-system/css/{$css}\\.css\\?v=[0-9a-f]{10}#", $html);
        }
        $this->assertMatchesRegularExpression('#/design-system/js/ds\\.js\\?v=[0-9a-f]{10}#', $html);
        // the preload URL must match the url() in base.css exactly, so no ?v on fonts
        $this->assertStringContainsString('/design-system/fonts/Geist-Variable.woff2" as="font"', $html);
        $this->assertStringContainsString('id="btn-spinner-template"', $html);
    }

    public function test_statuses_come_from_one_vocabulary(): void
    {
        $statuses = Status::all();
        $this->assertNotEmpty($statuses);

        // Every key in config renders its fixed label and carries its tone
        foreach ($statuses as $key => $status) {
            $html = $this->flatten(Blade::render('<x-ui.status :is="$key" />', ['key' => $key]));
            $this->assertMatchesRegularExpression('/data-status="'.$key.'" data-status-tone="'.$status['tone'].'"[^>]*>\s*<span class="badge__dot[^"]*" aria-hidden="true"><\/span>\s*'.preg_quote(e($status['label']), '/').'\s*</', $html);
        }

        // Rows and cards carry it too; ended statuses say so
        $this->assertSame('data-status="in_service" data-status-tone="primary"', (string) Status::attributes('in_service'));
        $this->assertSame('data-status="cancelled" data-status-tone="neutral" data-status-ended', (string) Status::attributes('cancelled'));
        $card = $this->flatten(Blade::render('<x-ui.card padding="small" status="checked_in">Maria</x-ui.card>'));
        $this->assertMatchesRegularExpression('/class="card card--pad-small"[^>]*data-status="checked_in" data-status-tone="success"/', $card);
        $this->assertSame('badge', Status::style());
    }
}
