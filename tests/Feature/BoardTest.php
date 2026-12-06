<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class BoardTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_a_timeline_is_an_ordered_list_of_events(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.timeline order="newest" density="compact">
                <x-ui.timeline-day label="Today" />
                <x-ui.timeline-item title="Booked online" time="3:12 PM" datetime="2026-12-01T15:12" />
                <x-ui.timeline-item tone="success" icon="check" time="9:24 AM"><x-slot:title><strong>Ana</strong> checked Maria in</x-slot:title></x-ui.timeline-item>
                <x-ui.timeline-item avatar="Leo Park" title="Leo left a note" time="9:40 AM">Running late.</x-ui.timeline-item>
            </x-ui.timeline>
        BLADE));

        $this->assertStringContainsString('<ol class="timeline timeline--compact" aria-label="Activity, newest first">', $html);
        $this->assertStringContainsString('<li class="timeline-day"><span>Today</span></li>', $html);
        $this->assertStringContainsString('<li class="timeline-item timeline-item--neutral timeline-item--dot">', $html);
        $this->assertStringContainsString('<time class="timeline-item__time" datetime="2026-12-01T15:12" >3:12 PM</time>', $html);
        $this->assertStringContainsString('timeline-item--success timeline-item--icon', $html);
        $this->assertStringContainsString('<p class="timeline-item__title"><strong>Ana</strong> checked Maria in</p>', $html);
        $this->assertStringContainsString('timeline-item--avatar', $html);
        $this->assertMatchesRegularExpression('/<div class="timeline-item__body">\s*Running late\.\s*<\/div>/', $html);
        $this->assertSame(3, substr_count($html, 'class="timeline-item__marker" aria-hidden="true"'));
    }

    public function test_a_kanban_board_names_its_columns_and_explains_moving(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.kanban label="Pipeline">
                <x-ui.kanban-column key="todo" title="To do" tone="info" :limit="1">
                    <x-ui.kanban-card id="1" tone="info" name="First"><p class="kanban-card__title">First</p></x-ui.kanban-card>
                    <x-ui.kanban-card id="2"><p class="kanban-card__title">Second</p></x-ui.kanban-card>
                </x-ui.kanban-column>
                <x-ui.kanban-column key="done" title="Done" empty="Nothing finished yet" />
            </x-ui.kanban>
        BLADE));

        $this->assertStringContainsString('<div class="kanban" id="kanban-pipeline" role="region" aria-label="Pipeline" data-kanban>', $html);
        $this->assertStringContainsString('<p class="sr-only" id="kanban-pipeline-howto">To move a card, press Space', $html);
        $this->assertStringContainsString('aria-live="assertive" data-kanban-live', $html);
        // Count and limit: 2 cards over a limit of 1
        $this->assertStringContainsString('class="kanban-column is-over-limit" data-column="todo" data-limit="1" aria-labelledby="kanban-pipeline-todo"', $html);
        $this->assertStringContainsString('<span class="kanban-column__count" data-kanban-count>2<span class="kanban-column__limit"> / 1</span></span>', $html);
        $this->assertStringContainsString('role="list" aria-labelledby="kanban-pipeline-done" data-kanban-list data-empty="Nothing finished yet"', $html);
        $this->assertStringContainsString('<article class="kanban-card kanban-card--info" role="listitem" tabindex="0" data-kanban-card data-id="1" aria-roledescription="movable card" aria-describedby="kanban-pipeline-howto" data-name="First" >', $html);
        $this->assertStringContainsString('<article class="kanban-card" role="listitem" tabindex="0" data-kanban-card data-id="2"', $html);
    }

    public function test_the_board_page_puts_each_appointment_in_its_stage(): void
    {
        $html = $this->flatten($this->get('/board')->assertOk()->getContent());

        $this->assertMatchesRegularExpression('/aria-current="page"\s*>Board<\/a>/', $html);
        $this->assertStringContainsString('<meta name="csrf-token"', $html);
        foreach (['waiting' => 3, 'here' => 1, 'chair' => 1, 'done' => 1, 'missed' => 2] as $column => $n) {
            $this->assertMatchesRegularExpression('/data-column="'.$column.'".*?data-kanban-count>'.$n.'/', $html, $column);
        }
        $this->assertStringContainsString('data-drawer-src="http://localhost/appointments/3"', $html);
        $this->assertStringContainsString('data-activity', $html);
    }

    public function test_a_move_answers_with_the_new_badge_and_activity_line(): void
    {
        $res = $this->postJson('/board/move', ['id' => 4, 'to' => 'chair'])->assertOk();

        $this->assertSame('in_service', $res->json('status'));
        $this->assertSame('primary', $res->json('tone'));
        $this->assertStringContainsString('data-status="in_service"', $res->json('badge'));
        $this->assertStringContainsString('moved James Carter to In the chair', $res->json('activity'));
        $this->assertStringContainsString('timeline-item--avatar is-new', $res->json('activity'));

        $this->postJson('/board/move', ['id' => 4, 'to' => 'chair', 'fail' => true])->assertStatus(503)->assertJsonFragment(['message' => 'Couldn’t save the move for James Carter. It’s back where it was.']);
        $this->postJson('/board/move', ['id' => 4, 'to' => 'nowhere'])->assertStatus(422);
        $this->postJson('/board/move', ['id' => 99, 'to' => 'done'])->assertNotFound();
    }

    public function test_the_appointment_history_is_a_timeline(): void
    {
        $html = $this->flatten($this->get('/appointments/5')->getContent());
        $this->assertStringContainsString('<ol class="timeline timeline--compact"', $html);
        $this->assertStringContainsString('timeline-item--attention timeline-item--dot', $html);
    }
}
