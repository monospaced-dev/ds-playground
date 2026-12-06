<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class EmptyAndLoadingTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_an_empty_state_has_a_title_a_reason_and_a_way_forward(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.empty-state icon="calendar" title="No appointments yet" description="Book your first client." size="large" heading="h2">
                <x-slot:actions><x-ui.button variant="primary">New appointment</x-ui.button></x-slot:actions>
            </x-ui.empty-state>
        BLADE));

        $this->assertStringContainsString('<div class="empty-state empty-state--large empty-state--neutral">', $html);
        $this->assertStringContainsString('<div class="empty-state__visual" aria-hidden="true"><svg', $html);
        $this->assertStringContainsString('<h2 class="empty-state__title">No appointments yet</h2>', $html);
        $this->assertStringContainsString('<p class="empty-state__description">Book your first client.</p>', $html);
        $this->assertStringContainsString('<div class="empty-state__actions">', $html);
    }

    public function test_an_empty_state_without_icon_or_actions_stays_minimal(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.empty-state title="All caught up" tone="success" heading="nope" />'));

        $this->assertStringContainsString('empty-state--success', $html);
        $this->assertStringContainsString('<h3 class="empty-state__title">All caught up</h3>', $html); // unknown heading falls back
        $this->assertStringNotContainsString('empty-state__visual', $html);
        $this->assertStringNotContainsString('empty-state__actions', $html);
        $this->assertStringNotContainsString('empty-state__description', $html);
    }

    public function test_skeletons_are_hidden_from_screen_readers_and_keep_their_size(): void
    {
        $lines = $this->flatten(Blade::render('<x-ui.skeleton :lines="3" />'));
        $this->assertStringContainsString('<span class="skeleton-lines" aria-hidden="true">', $lines);
        $this->assertSame(3, substr_count($lines, 'class="skeleton skeleton--line"'));
        $this->assertStringContainsString('style="width: 65%"', $lines); // the last line is shorter

        $circle = $this->flatten(Blade::render('<x-ui.skeleton shape="circle" size="40px" />'));
        $this->assertStringContainsString('style="--skeleton-size: 40px"', $circle);
        $this->assertStringContainsString('class="skeleton skeleton--circle"', $circle);

        // A caller's style adds to the size instead of replacing it
        $pill = $this->flatten(Blade::render('<x-ui.skeleton width="76px" height="20px" style="border-radius: 999px" />'));
        $this->assertStringContainsString('style="width: 76px; height: 20px; border-radius: 999px;"', $pill);
    }

    public function test_loading_announces_what_is_loading_once(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.loading label="Loading appointments"><x-ui.skeleton /></x-ui.loading>'));

        $this->assertStringContainsString('<div class="loading" aria-busy="true">', $html);
        $this->assertStringContainsString('<span class="sr-only" role="status">Loading appointments…</span>', $html);
        $this->assertStringContainsString('<div class="loading__placeholder" aria-hidden="true">', $html);
    }

    public function test_the_feedback_page_and_the_empty_table_use_them(): void
    {
        $feedback = $this->flatten($this->get('/feedback')->assertOk()->getContent());
        foreach (['No appointments yet', 'No clients match “Rosa”', 'Couldn’t load the schedule', 'You’re all caught up'] as $title) {
            $this->assertStringContainsString($title, $feedback);
        }
        $this->assertStringContainsString('<div class="loading" data-load-placeholder="data-load-placeholder" hidden="hidden" aria-busy="true">', $feedback);

        $data = $this->flatten($this->get('/data?status=no_show')->getContent());
        $this->assertMatchesRegularExpression('/<tr class="table-empty">\s*<td colspan="8">\s*<div class="empty-state empty-state--medium empty-state--neutral">/', $data);
    }
}
