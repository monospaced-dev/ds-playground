<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Monospaced\DesignSystem\Status;
use Tests\TestCase;

class CardAndStatusTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_a_card_with_a_header_body_and_footer(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.card title="Quick booking" description="Saturday" as="section" heading="h2">
                <x-slot:actions><button>More</button></x-slot:actions>
                <p>Body</p>
                <x-slot:footer><button>Book</button></x-slot:footer>
            </x-ui.card>
        BLADE));

        $this->assertMatchesRegularExpression('/<section class="card card--pad-medium" aria-labelledby="(card-\w+)"\s*> <header class="card__header"> <div class="card__titles"> <h2 class="card__title" id="\1">\s*Quick booking\s*<\/h2>/', $html);
        $this->assertStringContainsString('<p class="card__description">Saturday</p>', $html);
        $this->assertStringContainsString('<div class="card__actions"><button>More</button></div>', $html);
        $this->assertStringContainsString('<div class="card__body"><p>Body</p></div>', $html);
        $this->assertStringContainsString('<footer class="card__footer"><button>Book</button></footer>', $html);
    }

    public function test_a_plain_card_is_only_a_body_and_a_linked_card_lifts(): void
    {
        $plain = $this->flatten(Blade::render('<x-ui.card variant="muted" padding="large">Hi</x-ui.card>'));
        $this->assertStringContainsString('<div class="card card--muted card--pad-large" > <div class="card__body">Hi</div>', $plain);
        $this->assertStringNotContainsString('card__header', $plain);

        $linked = $this->flatten(Blade::render('<x-ui.card title="Maria Lopez" href="/clients/1" status="completed" padding="small" />'));
        $this->assertStringContainsString('class="card card--pad-small card--interactive"', $linked);
        $this->assertStringContainsString('<a href="/clients/1" class="card__link">Maria Lopez</a>', $linked);
        $this->assertStringContainsString('data-status="completed" data-status-tone="neutral" data-status-ended', $linked);
    }

    public function test_statuses_come_from_config_with_defaults(): void
    {
        config(['design-system.statuses' => [
            'open' => ['label' => 'Open', 'tone' => 'success'],
            'waiting' => 'Waiting on customer',
            'closed' => ['label' => 'Closed', 'tone' => 'nope', 'shape' => 'dash', 'ended' => true],
        ]]);

        $this->assertSame(['open', 'waiting', 'closed'], array_keys(Status::all()));
        $this->assertSame(['label' => 'Waiting on customer', 'tone' => 'neutral', 'shape' => 'dot', 'ended' => false], Status::find('waiting'));
        $this->assertSame('neutral', Status::tone('closed')); // an unknown tone falls back
        $this->assertSame('data-status="closed" data-status-tone="neutral" data-status-ended', (string) Status::attributes('closed'));

        $html = $this->flatten(Blade::render('<x-ui.status is="open" size="large" />'));
        $this->assertStringContainsString('<span class="badge status badge--success badge--large" data-status="open" data-status-tone="success">', $html);
        $this->assertStringContainsString('<span class="badge__dot" aria-hidden="true"></span> Open', $html);

        $dash = $this->flatten(Blade::render('<x-ui.status is="closed" />'));
        $this->assertStringContainsString('<span class="badge__dot badge__dot--dash" aria-hidden="true"></span> Closed', $dash);

        config(['design-system.status_style' => 'edge']);
        $this->assertSame('edge', Status::style());
        config(['design-system.status_style' => 'sparkles']);
        $this->assertSame('badge', Status::style());
    }

    public function test_board_cards_carry_their_status_and_moves_report_ended(): void
    {
        $html = $this->flatten($this->get('/board')->getContent());
        $this->assertMatchesRegularExpression('/data-kanban-card data-id="1"[^>]*data-status="completed" data-status-tone="neutral" data-status-ended/', $html);
        $this->assertStringNotContainsString('kanban-card--', $html); // no always-on edge

        $this->assertTrue($this->postJson('/board/move', ['id' => 4, 'to' => 'done'])->json('ended'));
        $this->assertFalse($this->postJson('/board/move', ['id' => 4, 'to' => 'chair'])->json('ended'));
    }
}
