<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Renders every playground page and drives the booking form, so a broken
 * component shows up as a failing test instead of a blank page.
 */
class DesignSystemTest extends TestCase
{
    public static function pages(): array
    {
        return [
            'preview' => ['/preview'],
            'calendar' => ['/calendar'],
            'buttons' => ['/'],
            'buttons with every option' => ['/?variant=danger&size=large&leading=calendar&trailing=chevron-down&loading=1&block=1'],
            'forms' => ['/forms'],
            'forms: invalid select' => ['/forms?control=select&invalid=1&optional=1&size=large'],
            'forms: disabled textarea' => ['/forms?control=textarea&disabled=1'],
            'choices' => ['/choices'],
            'feedback' => ['/feedback'],
            'overlays' => ['/overlays'],
            'data' => ['/data'],
            'data: compact, sorted by price' => ['/data?density=compact&sort=price&dir=desc'],
            'data: empty filter' => ['/data?status=no_show'],
            'gallery' => ['/gallery'],
            'example' => ['/example'],
        ];
    }

    /** @dataProvider pages */
    public function test_page_renders(string $uri): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertDontSee('Undefined variable');
    }

    public function test_form_control_ties_label_hint_and_input_together(): void
    {
        $html = $this->flatten($this->get('/example')->getContent());

        $this->assertStringContainsString('for="email"', $html);
        $this->assertStringContainsString('id="email" name="email"', $html);
        $this->assertStringContainsString('aria-describedby="email-hint"', $html);
    }

    public function test_choice_groups_render_as_fieldsets_with_generated_ids(): void
    {
        $html = $this->flatten($this->get('/choices')->getContent());

        $this->assertStringContainsString('<fieldset', $html);
        $this->assertStringContainsString('id="c_addons-treatment" name="c_addons[]" value="treatment"', $html);
        $this->assertStringContainsString('id="t_notify-sms" name="t_notify[]"', $html);
        $this->assertStringContainsString('role="switch"', $html);
    }

    public function test_standalone_error_is_shown_not_leaked_as_an_attribute(): void
    {
        $this->get('/choices')
            ->assertSee('id="c_terms-error"', false)
            ->assertDontSee('error="Accept', false);
    }

    public function test_empty_booking_shows_every_error_and_keeps_what_was_picked(): void
    {
        $response = $this->from('/example')->followingRedirects()->post('/example', [
            'addons' => ['Gloss'],
        ]);

        $response->assertOk();
        foreach (['name', 'email', 'service', 'stylist', 'policy'] as $field) {
            $response->assertSee("id=\"{$field}-error\"", false);
        }
        $response->assertSee('Choose a stylist, or first available.');
        $response->assertSee('aria-invalid="true"', false);
        // the add-on the user ticked is still ticked
        $this->assertMatchesRegularExpression('/id="addons-gloss"[^>]*checked/', $response->getContent());
        // the reminders toggle was off in the submission, so it stays off
        $this->assertDoesNotMatchRegularExpression('/id="reminders"[^>]*checked/', $response->getContent());
    }

    public function test_valid_booking_redirects_with_a_confirmation(): void
    {
        $this->from('/example')->followingRedirects()->post('/example', [
            'name' => 'Maria Lopez',
            'email' => 'maria@example.com',
            'service' => 'Color',
            'date' => now()->addDay()->toDateString(),
            'stylist' => 'Ana',
            'addons' => ['Gloss'],
            'reminders' => '1',
            'policy' => '1',
        ])
            ->assertOk()
            ->assertSee('Color with gloss booked for Maria Lopez with Ana')
            ->assertSee('"message":"Booking confirmed"', false)
            ->assertSee('banner banner--success', false)
            ->assertDontSee('id="name-error"', false);
    }

    public function test_banners_use_the_right_live_region_role(): void
    {
        $html = $this->flatten($this->get('/feedback')->getContent());

        $this->assertStringContainsString('class="banner banner--info" role="status"', $html);
        $this->assertStringContainsString('class="banner banner--danger" role="alert"', $html);
        $this->assertStringContainsString('data-dismiss-key="feedback-demo-remembered"', $html);
        $this->assertStringContainsString('data-dismiss="banner"', $html);
    }

    public function test_every_page_has_one_toaster_region(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertSame(1, substr_count($html, 'id="toaster"'));
        $this->assertStringContainsString('aria-live="polite"', $html);
        $this->assertStringNotContainsString('id="toast-initial"', $html);
    }

    public function test_a_flashed_toast_is_handed_to_the_page(): void
    {
        $this->from('/feedback')->followingRedirects()
            ->post('/feedback/toast', ['variant' => 'danger'])
            ->assertOk()
            ->assertSee('id="toast-initial"', false)
            ->assertSee('"variant":"danger"', false);
    }

    public function test_a_flashed_string_toast_works_too(): void
    {
        $this->withSession(['toast' => 'Settings saved'])
            ->get('/feedback')
            ->assertSee('[{"message":"Settings saved"}]', false);
    }

    public function test_dialogs_are_named_and_wired_to_their_buttons(): void
    {
        $html = $this->flatten($this->get('/overlays')->getContent());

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
        $html = $this->flatten($this->get('/overlays')->getContent());

        $this->assertStringContainsString('id="appt-1-menu" popover role="menu"', $html);
        $this->assertStringContainsString('popovertarget="appt-1-menu"', $html);
        $this->assertStringContainsString('role="menuitem" tabindex="-1"', $html);
        $this->assertStringContainsString('aria-disabled="true"', $html);
        $this->assertStringContainsString("toast('Reminder sent to Maria Lopez')", html_entity_decode($html, ENT_QUOTES));
    }

    public function test_cancelling_from_the_dialog_confirms_with_a_toast(): void
    {
        $this->from('/overlays')->followingRedirects()
            ->post('/overlays/cancel')
            ->assertOk()
            ->assertSee('"message":"Appointment cancelled"', false);
    }

    public function test_an_invalid_reschedule_reopens_the_dialog_with_errors(): void
    {
        $response = $this->from('/overlays')->followingRedirects()
            ->post('/overlays/reschedule', ['date' => now()->addDay()->toDateString()]);

        $response->assertOk()->assertSee('Pick a time.');
        $this->assertMatchesRegularExpression('/<dialog id="reschedule"[^>]*data-open/', $this->flatten($response->getContent()));
    }

    public function test_a_valid_reschedule_confirms_the_new_time(): void
    {
        $this->from('/overlays')->followingRedirects()
            ->post('/overlays/reschedule', ['date' => '2030-01-15', 'time' => '14:30'])
            ->assertOk()
            ->assertSee('Moved to Tue, Jan 15 at 2:30 PM');
    }

    public function test_sortable_headers_link_to_the_next_direction_and_announce_the_current_one(): void
    {
        $html = html_entity_decode($this->flatten($this->get('/data?sort=price&dir=asc')->getContent()));

        $this->assertMatchesRegularExpression('/<th scope="col" class="is-numeric" aria-sort="ascending"\s*>\s*<a class="th-sort" href="[^"]*sort=price&dir=desc/', $html);
        $this->assertStringContainsString('aria-sort="none"', $html);
    }

    public function test_the_table_sorts_on_the_server(): void
    {
        // Only look at the table rows; the avatar gallery above also has names in it
        $rows = fn (string $html) => substr($html, strpos($html, '<tbody>'));
        $asc = $rows($this->get('/data?sort=price&dir=asc')->getContent());
        $desc = $rows($this->get('/data?sort=price&dir=desc')->getContent());

        // Aisha's consultation is free, Elena's highlights cost the most: each leads its first page
        $first = fn (string $tbody) => preg_match('/cell-entity__name">([^<]+)</', $tbody, $m) ? $m[1] : null;
        $this->assertSame('Aisha Bello', $first($asc));
        $this->assertSame('Elena Petrova', $first($desc));
        // ...and the other end of the list is a page away
        $this->assertStringNotContainsString('Elena Petrova', $asc);
    }

    public function test_filtering_to_nothing_shows_the_empty_state(): void
    {
        $this->get('/data?status=no_show')
            ->assertOk()
            ->assertSee('No no-show appointments')
            ->assertSee('Show all appointments')
            ->assertDontSee('data-select-row', false);
    }

    public function test_avatars_have_initials_a_stable_tint_and_a_name(): void
    {
        $html = $this->flatten($this->get('/data')->getContent());

        $this->assertMatchesRegularExpression('/class="avatar avatar--large avatar--tint-\d" role="img" aria-label="Ana Reyes, available"/', $html);
        $this->assertStringContainsString('<span aria-hidden="true">ML</span>', $html);
        preg_match_all('/avatar--tint-(\d)" (?:role="img" aria-label|aria-hidden="true")[^>]*>\s*<span aria-hidden="true">ML</', $html, $m);
        $this->assertCount(1, array_unique($m[1]), 'Maria Lopez should get the same tint everywhere');
    }

    public function test_badges_carry_their_status_in_words(): void
    {
        $this->get('/data')
            ->assertSee('class="badge badge--success"', false)
            ->assertSee('Confirmed')
            ->assertSee('class="badge__dot"', false);
    }

    public function test_pages_load_the_design_system_assets_from_the_package(): void
    {
        $html = $this->get('/')->getContent();

        foreach (['tokens', 'base', 'button', 'form', 'choice', 'feedback', 'overlay', 'data'] as $css) {
            $this->assertMatchesRegularExpression("#/design-system/css/{$css}\\.css\\?v=[0-9a-f]{10}#", $html);
        }
        $this->assertMatchesRegularExpression('#/design-system/js/ds\\.js\\?v=[0-9a-f]{10}#', $html);
        // the preload URL must match the url() in base.css exactly, so no ?v on fonts
        $this->assertStringContainsString('/design-system/fonts/Geist-Variable.woff2" as="font"', $html);
        $this->assertStringContainsString('id="btn-spinner-template"', $html);
    }

    public function test_the_package_serves_its_css_js_and_fonts(): void
    {
        $this->get('/design-system/css/tokens.css?v=abc')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/css; charset=utf-8')
            ->assertHeader('Cache-Control', 'immutable, max-age=31536000, public');

        $this->get('/design-system/js/ds.js')->assertOk()->assertHeader('Content-Type', 'text/javascript; charset=utf-8');
        $this->get('/design-system/fonts/Geist-Variable.woff2')->assertOk()->assertHeader('Content-Type', 'font/woff2');
    }

    public function test_the_asset_route_only_serves_known_files(): void
    {
        $this->get('/design-system/css/missing.css')->assertNotFound();
        $this->get('/design-system/css/..%2F..%2Fcomposer.json')->assertNotFound();
        $this->get('/design-system/views/components/ui/button.blade.php')->assertNotFound();
    }

    public function test_every_page_has_the_tweaks_panel_closed_by_default(): void
    {
        $html = $this->flatten($this->get('/preview')->getContent());

        $this->assertStringContainsString('<aside id="tweaks" class="tweaks" aria-labelledby="tweaks-title" hidden>', $html);
        $this->assertStringContainsString('data-tweaks-toggle="data-tweaks-toggle" aria-controls="tweaks" aria-expanded="false"', $html);
        foreach (['tw-primary', 'tw-radius', 'tw-pill', 'tw-textSize', 'tw-density', 'tw-shadow', 'tw-motion', 'tw-font', 'tw-statusStyle'] as $control) {
            $this->assertStringContainsString('name="'.$control.'"', $html);
        }
    }

    public function test_statuses_come_from_one_vocabulary(): void
    {
        $html = $this->flatten($this->get('/preview')->getContent());

        // Every key in config renders its fixed label, and rows and cards carry its tone
        foreach (\App\Support\BookingStatus::all() as $key => $status) {
            $this->assertMatchesRegularExpression('/data-status="'.$key.'" data-status-tone="'.$status['tone'].'"[^>]*>\s*<span class="badge__dot[^"]*" aria-hidden="true"><\/span>\s*'.preg_quote(e($status['label']), '/').'\s*</', $html);
        }
        $this->assertStringContainsString('<tr data-status="in_service" data-status-tone="primary">', $html);
        $this->assertStringContainsString('<tr data-status="cancelled" data-status-tone="neutral" data-status-ended>', $html);
        $this->assertMatchesRegularExpression('/class="card card--pad-small status-card"[^>]*data-status="checked_in" data-status-tone="success"/', $html);
        $this->assertStringContainsString('<html lang="en" data-status-style="badge">', $html);
    }

    public function test_an_unknown_status_fails_loudly(): void
    {
        $this->expectException(\Illuminate\View\ViewException::class);
        $this->expectExceptionMessage('Unknown status [arrived]');

        \Illuminate\Support\Facades\Blade::render('<x-ui.status is="arrived" />');
    }

    /** Components put each attribute on its own line; collapse whitespace to compare. */
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }
}
