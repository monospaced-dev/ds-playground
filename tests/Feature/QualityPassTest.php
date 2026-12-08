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

    public function test_choice_text_is_escaped_once(): void
    {
        $name = "Women's Blowout · Short";
        $html = Blade::render(
            '<x-ui.radio card name="s" value="Rock & Roll\'s" :label="$n" :hint="$n" :aside="$n" />'
            .'<x-ui.checkbox name="c" :label="$n" :hint="$n" />'
            .'<x-ui.toggle name="t" :label="$n" />'
            .'<x-ui.choice-group label="G" name="g" selected="a"><x-ui.radio value="a" :label="$n" /></x-ui.choice-group>',
            ['n' => $name],
        );

        $this->assertStringNotContainsString('&amp;#039;', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);
        $this->assertSame(7, substr_count($html, 'Women&#039;s Blowout'));
        $this->assertStringContainsString('value="Rock &amp; Roll&#039;s"', $html);
        $this->assertMatchesRegularExpression('/name="g"[^>]*value="a"[^>]*checked|value="a"[^>]*checked/', $html);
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

    public function test_numeric_option_keys_are_selected(): void
    {
        // PHP turns "2" back into 2 as an array key; the current value is compared as a string
        $seg = Blade::render('<x-ui.segmented-control label="Stylist" :value="$v" :options="[1 => \'Maya\', 2 => \'Jordan\']" />', ['v' => 2]);
        $this->assertMatchesRegularExpression('/value="2"\s+checked/', $seg);
        $this->assertDoesNotMatchRegularExpression('/value="1"\s+checked/', $seg);

        $tabs = Blade::render('<x-ui.tabs label="Year" :selected="$v" :tabs="[2025 => \'2025\', 2026 => \'2026\']"><x-slot:2025>a</x-slot:2025><x-slot:2026>b</x-slot:2026></x-ui.tabs>', ['v' => 2026]);
        $this->assertMatchesRegularExpression('/tab-2026"[^>]*aria-selected="true"/', $tabs);
    }

    public function test_choice_labels_are_escaped_once(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-ui.choice-group label="Service" name="service" :selected="2">
                <x-ui.radio :value="1" label="Women's Blowout" hint="Smooth & glossy" />
                <x-ui.radio :value="2" label="Kids" wire:click="pick(2)" />
            </x-ui.choice-group>
            <x-ui.checkbox name="terms" label="Terms & conditions" :checked="true" />
            <x-ui.toggle name="reminders" label="Text me" :checked="false" />
        BLADE);
        $this->assertStringContainsString('Women&#039;s Blowout', $html);
        $this->assertStringNotContainsString('&amp;#039;', $html);
        $this->assertStringContainsString('Smooth &amp; glossy', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);
        $this->assertMatchesRegularExpression('/value="2"[^>]*checked/', $html);
        $this->assertStringContainsString('wire:click="pick(2)"', $html);
        $this->assertMatchesRegularExpression('/name="terms"[^>]*checked/', $html);
        $this->assertDoesNotMatchRegularExpression('/name="reminders"[^>]*checked/', $html);
    }
}
