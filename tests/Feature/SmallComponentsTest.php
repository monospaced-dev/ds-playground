<?php

namespace Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class SmallComponentsTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_a_description_list_pairs_labels_and_values(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.description-list size="small" dividers label-width="80px">
                <x-ui.description-item label="Phone" copy="(210) 555-0142">(210) 555-0142</x-ui.description-item>
                <x-ui.description-item label="Birthday" />
                <x-ui.description-item label="Reminders">Text<x-slot:actions><button>Change</button></x-slot:actions></x-ui.description-item>
            </x-ui.description-list>
        BLADE));

        $this->assertStringContainsString('<dl style="--dl-label-width: 80px" class="description-list description-list--horizontal description-list--small description-list--dividers">', $html);
        $this->assertStringContainsString('<div class="description-list__item"> <dt class="description-list__label">Phone</dt>', $html);
        $this->assertMatchesRegularExpression('/aria-label="Copy phone" data-copy="\(210\) 555-0142"/', $html);
        $this->assertStringContainsString('<span class="description-list__empty">Not set</span>', $html);
        $this->assertStringContainsString('<span class="description-list__actions"><button>Change</button></span>', $html);
    }

    public function test_icon_buttons_get_a_tooltip_instead_of_a_title(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.icon-button aria-label="Send reminder"><x-icon.bell /></x-ui.icon-button>'));
        $this->assertStringContainsString('data-tooltip="Send reminder"', $html);
        $this->assertStringNotContainsString('title=', $html);

        $custom = Blade::render('<x-ui.icon-button aria-label="Copy" tooltip="Copy booking link"><x-icon.copy /></x-ui.icon-button>');
        $this->assertStringContainsString('data-tooltip="Copy booking link"', $custom);

        $none = Blade::render('<x-ui.icon-button aria-label="Close" :tooltip="false"><x-icon.x /></x-ui.icon-button>');
        $this->assertStringNotContainsString('data-tooltip', $none);
    }

    public function test_a_stepper_marks_done_current_and_upcoming_steps(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.stepper label="Booking progress" current="time" :steps="[\'service\' => [\'label\' => \'Service\', \'description\' => \'Color\', \'href\' => \'/book/service\'], \'stylist\' => \'Stylist\', \'time\' => \'Time\', \'confirm\' => \'Confirm\']" />'));

        $this->assertStringContainsString('<nav class="stepper stepper--horizontal" aria-label="Booking progress">', $html);
        $this->assertStringContainsString('Step 3 of 4 <span>·</span> <strong>Time</strong>', $html);
        $this->assertStringContainsString('style="--steps: 4; --at: 2"', $html);
        // A finished step with a link goes back; one without stays text
        $this->assertMatchesRegularExpression('/<li class="stepper__step is-complete"> <a class="stepper__target" href="\/book\/service"/', $html);
        $this->assertMatchesRegularExpression('/<li class="stepper__step is-complete"> <span class="stepper__target"/', $html);
        $this->assertStringContainsString('<span class="sr-only">, done</span>', $html);
        $this->assertStringContainsString('<span class="stepper__description">Color</span>', $html);
        $this->assertMatchesRegularExpression('/<li class="stepper__step is-current"> <span class="stepper__target"\s+aria-current="step"/', $html);
        $this->assertMatchesRegularExpression('/is-upcoming.*?<span class="stepper__marker" aria-hidden="true"><span>4<\/span><\/span>/', $html);
    }

    public function test_pagination_shows_a_window_of_pages_and_a_summary(): void
    {
        $p = new LengthAwarePaginator(range(1, 10), 194, 10, 7, ['path' => '/clients']);
        $html = $this->flatten(Blade::render('<x-ui.pagination :paginator="$p" noun="client" />', ['p' => $p]));

        $this->assertStringContainsString('<nav class="pagination" aria-label="Pages">', $html);
        $this->assertStringContainsString('Showing <strong>61–70</strong> of <strong>194</strong> clients', $html);
        preg_match_all('/aria-label="Page (\d+)"/', $html, $m);
        $this->assertSame(['1', '6', '7', '8', '20'], $m[1]);
        $this->assertSame(2, substr_count($html, 'class="pagination__gap" aria-hidden="true">…'));
        $this->assertStringContainsString('href="/clients?page=7" aria-current="page"', $html);
        $this->assertStringContainsString('href="/clients?page=6" rel="prev"', $html);
        $this->assertStringContainsString('href="/clients?page=8" rel="next"', $html);
    }

    public function test_pagination_edges_compact_and_simple(): void
    {
        $first = $this->flatten(Blade::render('<x-ui.pagination :paginator="$p" />', ['p' => new LengthAwarePaginator(range(1, 5), 18, 5, 1, ['path' => '/x'])]));
        $this->assertMatchesRegularExpression('/<span class="pagination__link pagination__step" aria-disabled="true">.*?Previous/', $first);
        preg_match_all('/aria-label="Page (\d+)"/', $first, $m);
        $this->assertSame(['1', '2', '3', '4'], $m[1]); // a one-page gap shows the page instead of "…"

        $compact = $this->flatten(Blade::render('<x-ui.pagination :paginator="$p" compact :summary="false" />', ['p' => new LengthAwarePaginator(range(1, 5), 18, 5, 2, ['path' => '/x'])]));
        $this->assertStringContainsString('<li class="pagination__position">Page 2 of 4</li>', $compact);
        $this->assertStringNotContainsString('pagination__number', $compact);
        $this->assertStringNotContainsString('pagination__summary', $compact);

        $simple = $this->flatten(Blade::render('<x-ui.pagination :paginator="$p" />', ['p' => new Paginator(range(1, 6), 5, 2, ['path' => '/x'])]));
        $this->assertStringContainsString('Page <strong>2</strong>', $simple);
        $this->assertStringNotContainsString('pagination__number', $simple);

        $one = $this->flatten(Blade::render('<x-ui.pagination :paginator="$p" />', ['p' => new LengthAwarePaginator([1], 1, 5, 1, ['path' => '/x'])]));
        $this->assertStringNotContainsString('pagination__pages', $one);
        $this->assertStringContainsString('Showing <strong>1–1</strong> of <strong>1</strong> result', $one);
    }

    public function test_the_pages_use_them(): void
    {
        $data = $this->flatten($this->get('/data?status=confirmed&page=2')->assertOk()->getContent());
        $this->assertStringContainsString('Showing <strong>9–10</strong> of <strong>10</strong> appointments', $data);
        $this->assertStringContainsString('href="http://localhost/data?status=confirmed&amp;page=1" rel="prev"', $data);

        $nav = $this->flatten($this->get('/tabs?step=confirm')->assertOk()->getContent());
        $this->assertMatchesRegularExpression('/aria-current="page"\s*>Navigation<\/a>/', $nav);
        $this->assertStringContainsString('Step 4 of 4', $nav);
        $this->assertStringContainsString('Showing <strong>1–6</strong> of <strong>90</strong> clients', $nav);

        $this->assertStringContainsString('id="tooltip-title">Tooltip</h2>', $this->get('/overlays')->getContent());
        $this->assertStringContainsString('description-list description-list--horizontal description-list--small', $this->get('/appointments/3')->getContent());
    }
}
