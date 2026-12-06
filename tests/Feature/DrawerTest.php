<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class DrawerTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_a_drawer_is_a_named_dialog_with_a_panel(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.drawer id="edit-client" title="Edit client" description="Maria Lopez" side="start" size="large" src="/clients/1/edit">
                <x-slot:meta><x-ui.badge>VIP</x-ui.badge></x-slot:meta>
                <x-slot:actions><x-ui.icon-button aria-label="Open full page" variant="ghost"><x-icon.copy /></x-ui.icon-button></x-slot:actions>
                <p>Body</p>
                <x-slot:footer><x-ui.button data-drawer-close>Cancel</x-ui.button></x-slot:footer>
            </x-ui.drawer>
        BLADE));

        $this->assertStringContainsString('<dialog id="edit-client" class="drawer drawer--start drawer--large" aria-labelledby="edit-client-title" closedby="any" data-src="/clients/1/edit"', $html);
        $this->assertStringContainsString('<h2 class="drawer__title" id="edit-client-title" >Edit client</h2>', $html);
        $this->assertMatchesRegularExpression('/<p class="drawer__description">Maria Lopez<\/p>\s*<span class="badge">\s*VIP\s*<\/span>/', $html);
        $this->assertStringContainsString('<div class="drawer__actions">', $html);
        $this->assertMatchesRegularExpression('/aria-label="Close" data-drawer-close/', $html);
        $this->assertMatchesRegularExpression('/<div class="drawer__body">\s*<p>Body<\/p>\s*<\/div>/', $html);
        $this->assertStringContainsString('<footer class="drawer__footer">', $html);
    }

    public function test_an_empty_drawer_has_no_footer_and_can_be_required(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.drawer id="appointment" title="Appointment" :dismissible="false" open />'));

        $this->assertStringContainsString('closedby="none"', $html);
        $this->assertStringContainsString('data-open', $html);
        $this->assertStringNotContainsString('drawer__footer', $html);
        $this->assertStringNotContainsString('drawer__subtitle', $html);
    }

    public function test_an_appointment_loads_as_a_page_holding_one_panel(): void
    {
        $html = $this->flatten($this->get('/appointments/3')->assertOk()->getContent());

        $this->assertSame(1, substr_count($html, 'class="drawer__panel"'));
        $this->assertStringContainsString('<h2 class="drawer__title" >Maria Lopez</h2>', $html);
        $this->assertStringContainsString('Color · Sat, Dec 12 · 9:30 – 11:30 AM', $html);
        $this->assertStringContainsString('data-status="in_service"', $html);
        $this->assertStringContainsString('Service started', $html);
        $this->assertMatchesRegularExpression('/data-drawer-close[^>]*>\s*<span class="btn__content">\s*<span class="btn__label">Check out/', $html);
        $this->get('/appointments/999')->assertNotFound();
    }

    public function test_preview_and_calendar_open_appointments_in_one_shared_drawer(): void
    {
        foreach (['/preview' => 8, '/calendar' => 8] as $page => $count) {
            $html = $this->flatten($this->get($page)->getContent());
            $this->assertSame(1, substr_count($html, '<dialog id="appointment" class="drawer'), $page);
            $this->assertGreaterThanOrEqual($count, preg_match_all('/command="show-modal" commandfor="appointment"/', $html), $page);
            $this->assertStringContainsString('data-drawer-src="http://localhost/appointments/3" data-drawer-title="Maria Lopez"', $html);
        }
    }

    public function test_the_overlays_page_has_the_drawer_demos(): void
    {
        $html = $this->flatten($this->get('/overlays')->assertOk()->getContent());

        foreach (['edit-client', 'filters', 'appointment'] as $id) {
            $this->assertStringContainsString("<dialog id=\"{$id}\" class=\"drawer", $html);
        }
        // Fields in the drawer keep their own ids (see the dialog id fix)
        $this->assertStringContainsString('for="ec_name"', $html);
        $this->assertMatchesRegularExpression('/<input[^>]*id="ec_name"/', $html);
    }
}
