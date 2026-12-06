<?php

namespace Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class QualityPassTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_board_columns_take_their_heading_from_the_board_only(): void
    {
        $default = Blade::render('<x-ui.kanban label="Day"><x-ui.kanban-column key="a" title="Waiting" /></x-ui.kanban>');
        $this->assertMatchesRegularExpression('/<h3 class="kanban-column__title"[^>]*>Waiting<\/h3>/', $default);

        $set = Blade::render('<x-ui.kanban label="Day" heading="h2"><x-ui.kanban-column key="a" title="Waiting" /></x-ui.kanban>');
        $this->assertMatchesRegularExpression('/<h2 class="kanban-column__title"[^>]*>Waiting<\/h2>/', $set);

        // A card around the board has its own heading; the columns don't take it
        $nested = Blade::render('<x-ui.card title="Today" heading="h5"><x-ui.kanban label="Day"><x-ui.kanban-column key="a" title="Waiting" /></x-ui.kanban></x-ui.card>');
        $this->assertMatchesRegularExpression('/<h3 class="kanban-column__title"[^>]*>Waiting<\/h3>/', $nested);

        $junk = Blade::render('<x-ui.kanban label="Day" heading="div onclick=x"><x-ui.kanban-column key="a" title="Waiting" /></x-ui.kanban>');
        $this->assertStringContainsString('<h3 class="kanban-column__title"', $junk);
    }

    public function test_board_cards_are_list_items_not_articles(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.kanban label="Day"><x-ui.kanban-column key="a" title="Waiting"><x-ui.kanban-card id="1" name="Maria">Maria</x-ui.kanban-card></x-ui.kanban-column></x-ui.kanban>'));
        $this->assertStringContainsString('role="listitem"', $html);
        $this->assertStringNotContainsString('<article', $html);
    }

    public function test_each_pagination_can_have_its_own_name(): void
    {
        $p = new LengthAwarePaginator(range(1, 8), 40, 8, 2, ['path' => '/clients']);
        $this->assertStringContainsString('aria-label="Pages"', Blade::render('<x-ui.pagination :paginator="$p" />', ['p' => $p]));
        $this->assertStringContainsString('aria-label="Client pages"', Blade::render('<x-ui.pagination :paginator="$p" label="Client pages" />', ['p' => $p]));
    }

    public function test_a_loading_button_keeps_its_name_for_screen_readers(): void
    {
        $css = file_get_contents(base_path('../design-system/resources/css/button.css'));
        $rule = substr($css, strpos($css, '.btn[aria-busy="true"] > .btn__content'), 80);
        $this->assertStringContainsString('opacity: 0', $rule);
        $this->assertStringNotContainsString('visibility: hidden', $rule);
    }

    public function test_overlays_share_backdrop_tokens(): void
    {
        $tokens = file_get_contents(base_path('../design-system/resources/css/tokens.css'));
        $overlay = file_get_contents(base_path('../design-system/resources/css/overlay.css'));
        $this->assertSame(3, substr_count($tokens, '--backdrop:'));
        $this->assertSame(3, substr_count($tokens, '--backdrop-strong:'));
        $this->assertStringNotContainsString('rgb(13 10 13', $overlay);
    }

    public function test_days_that_cant_be_chosen_are_lighter_not_faded(): void
    {
        $css = file_get_contents(base_path('../design-system/resources/css/calendar.css'));
        $start = strpos($css, '.calendar__day[aria-disabled="true"] {');
        $rule = substr($css, $start, strpos($css, '}', $start) - $start);
        $this->assertStringNotContainsString('opacity', $rule);
        $this->assertStringContainsString('line-through', $rule);
        $this->assertStringContainsString('var(--fgColor-muted) 80%, var(--bgColor-default)', $rule);
    }
}
