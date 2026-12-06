<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class TabsTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_tabs_wire_each_tab_to_its_panel(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.tabs label="Client" selected="history" :tabs="['details' => 'Details', 'history' => ['label' => 'History', 'count' => 5], 'invoices' => ['label' => 'Invoices', 'disabled' => true]]">
                <x-slot:details>Details here</x-slot:details>
                <x-slot:history>History here</x-slot:history>
            </x-ui.tabs>
        BLADE));

        $this->assertStringContainsString('<div class="tabs" id="client-tabs" data-tabs>', $html);
        $this->assertStringContainsString('role="tablist" aria-label="Client" data-indicator', $html);
        $this->assertStringContainsString('role="tab" id="client-tabs-tab-details" data-tab="details" aria-controls="client-tabs-panel-details" aria-selected="false" tabindex="-1"', $html);
        $this->assertStringContainsString('id="client-tabs-tab-history" data-tab="history" aria-controls="client-tabs-panel-history" aria-selected="true" tabindex="0"', $html);
        $this->assertMatchesRegularExpression('/data-tab="invoices"[^>]*disabled/', $html);
        $this->assertStringContainsString('<span class="tabs__count" aria-label="5 items">5</span>', $html);
        $this->assertMatchesRegularExpression('/role="tabpanel" id="client-tabs-panel-details" aria-labelledby="client-tabs-tab-details" tabindex="0" hidden\s*>Details here<\/div>/', $html);
        $this->assertStringContainsString('id="client-tabs-panel-history" aria-labelledby="client-tabs-tab-history" tabindex="0" >History here</div>', $html);
    }

    public function test_the_first_enabled_tab_opens_by_default(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.tabs label="X" id="x" :tabs="[\'a\' => [\'label\' => \'A\', \'disabled\' => true], \'b\' => \'B\']" />'));
        $this->assertStringContainsString('data-tab="b" aria-controls="x-panel-b" aria-selected="true"', $html);
    }

    public function test_tabs_with_links_are_navigation_not_a_tablist(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.tabs label="Views" selected="week" :tabs="[\'day\' => [\'label\' => \'Day\', \'href\' => \'/c?view=day\'], \'week\' => [\'label\' => \'Week\', \'href\' => \'/c?view=week\', \'icon\' => \'calendar\']]" />'));

        $this->assertStringContainsString('<nav class="tabs tabs--links" aria-label="Views">', $html);
        $this->assertStringNotContainsString('role="tab', $html);
        $this->assertStringContainsString('<a href="/c?view=week" class="tabs__tab" aria-current="page" >', $html);
        $this->assertStringContainsString('class="tabs__icon" aria-hidden="true"', $html);
    }

    public function test_a_segmented_control_is_a_named_radio_group(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.segmented-control label="Layout" value="board" :options="[\'list\' => [\'label\' => \'List\', \'icon\' => \'list\'], \'board\' => \'Board\', \'map\' => [\'label\' => \'Map\', \'disabled\' => true], \'mode\' => [\'label\' => \'Dark\', \'icon\' => \'moon\', \'iconOnly\' => true, \'attributes\' => [\'data-theme-option\' => \'dark\']]]" size="small" block />'));

        $this->assertStringContainsString('class="segmented-control segmented-control--small segmented-control--block" role="radiogroup" aria-label="Layout" data-indicator', $html);
        $this->assertMatchesRegularExpression('/name="layout" value="board"\s+checked/', $html);
        $this->assertMatchesRegularExpression('/value="map"\s+disabled/', $html);
        $this->assertStringContainsString('class="segmented-control__item segmented-control__item--icon" data-tooltip="Dark"', $html);
        $this->assertMatchesRegularExpression('/value="mode"\s+aria-label="Dark" data-theme-option="dark"/', $html);
    }

    public function test_a_segmented_control_with_links_marks_the_current_page(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.segmented-control label="Period" value="week" :options="[\'today\' => [\'label\' => \'Today\', \'href\' => \'/?r=today\'], \'week\' => [\'label\' => \'This week\', \'href\' => \'/?r=week\']]" />'));

        $this->assertStringContainsString('<nav class="segmented-control segmented-control--medium" aria-label="Period" data-indicator>', $html);
        $this->assertStringContainsString('<a href="/?r=week" class="segmented-control__item" aria-current="page"', $html);
        $this->assertStringNotContainsString('type="radio"', $html);
    }

    public function test_the_tabs_page_and_its_form(): void
    {
        $html = $this->flatten($this->get('/tabs?view=month&range=week')->assertOk()->getContent());
        $this->assertMatchesRegularExpression('/aria-current="page"\s*>\s*(<svg[^>]*>.*?<\/svg>)?\s*<span>Month<\/span>/', $html);
        $this->assertStringContainsString('Showing the <strong>month</strong> view.', $html);

        $this->post('/tabs', ['reminder' => 'hours', 'density' => 'compact'])
            ->assertRedirect('/tabs')
            ->assertSessionHas('toast', 'Saved: reminders 2 hours before, compact rows');
        $this->post('/tabs', ['density' => 'dense'])->assertSessionHasErrors(['reminder', 'density']);
    }

    public function test_the_header_color_mode_switch_and_the_drawer_use_them(): void
    {
        $page = $this->flatten($this->get('/preview')->getContent());
        $this->assertStringContainsString('role="radiogroup" aria-label="Color mode"', $page);
        $this->assertSame(3, preg_match_all('/<input type="radio"[^>]*data-theme-option=/', $page));

        $panel = $this->flatten($this->get('/appointments/3')->getContent());
        $this->assertStringContainsString('<div class="tabs appt-tabs" id="appt-3" data-tabs>', $panel);
        $this->assertStringContainsString('<span class="tabs__count" aria-label="5 items">5</span>', $panel);
    }
}
