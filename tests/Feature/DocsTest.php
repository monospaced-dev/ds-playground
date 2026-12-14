<?php

namespace Tests\Feature;

use App\Docs\Docs;
use App\Docs\Highlighter;
use Monospaced\DesignSystem\Catalog;
use Tests\TestCase;

class DocsTest extends TestCase
{
    public function test_docs_redirects_to_the_introduction(): void
    {
        $this->get('/docs')->assertRedirect('/docs/introduction');
    }

    public function test_every_page_in_the_registry_renders_with_its_title_and_the_sidebar(): void
    {
        foreach (Docs::pages() as $slug => $page) {
            $this->get("/docs/$slug")
                ->assertOk()
                ->assertSee('<h1 class="docs-title">'.e($page['title']).'</h1>', false)
                ->assertSee('aria-current="page"', false)
                ->assertSee('Skip to content')
                // what every page used to check on the old demo pages: one toaster, the ⌘K
                // palette and its button, and the color-mode switch
                ->assertSee('id="toaster"', false)
                ->assertSee('class="command-palette" id="palette"', false)
                ->assertSee('command="show-modal" commandfor="palette"', false)
                ->assertSee('data-theme-option="dark"', false);
        }
    }

    public function test_an_unknown_page_is_not_found(): void
    {
        $this->get('/docs/nope')->assertNotFound();
    }

    public function test_examples_show_the_same_file_as_preview_and_code(): void
    {
        $html = $this->get('/docs/button')->assertOk()->getContent();
        // Rendered: a real primary button
        $this->assertStringContainsString('btn--primary', $html);
        // Shown: its Blade source, highlighted
        $this->assertStringContainsString('<span class="tk-tag">x-ui.button</span> <span class="tk-attr">variant</span>=<span class="tk-str">&quot;primary&quot;</span>', $html);
        $this->assertStringContainsString('data-docs-copy', $html);
    }

    public function test_the_props_table_lists_what_the_component_declares(): void
    {
        $html = $this->get('/docs/date-picker')->assertOk()->getContent();
        foreach (array_keys(Catalog::component('date-picker')['props']) as $prop) {
            $this->assertStringContainsString('<code class="docs-prop">'.Catalog::kebab($prop).'</code>', $html);
        }
        $this->assertStringContainsString('bool: pick a time as well', $html);
    }

    public function test_code_samples_written_in_the_page_are_not_rendered(): void
    {
        $html = $this->get('/docs/introduction')->assertOk()->getContent();
        $this->assertStringContainsString('<span class="tk-tag">x-ui.assets</span>', $html);
        $this->assertStringContainsString('<span class="tk-blade">{{ $slot }}</span>', $html);
    }

    public function test_conventions_renders_the_packages_own_markdown(): void
    {
        $html = $this->get('/docs/conventions')->assertOk()->getContent();
        $this->assertStringContainsString('borderColor-emphasis', $html);
        $this->assertStringContainsString('https://github.com/monospaced-dev/design-system/blob/main/docs/components.md', $html);
        $this->assertStringContainsString('data-docs-copy', $html);
    }

    public function test_the_icons_page_shows_every_icon(): void
    {
        $html = $this->get('/docs/icons')->assertOk()->getContent();
        foreach (Catalog::icons() as $icon) {
            $this->assertStringContainsString('data-copy-text="&lt;x-icon.'.$icon.' /&gt;"', $html);
        }
    }

    public function test_search_lists_every_page_and_the_theme_actions(): void
    {
        $labels = array_column(Docs::searchItems(), 'label');
        foreach (Docs::pages() as $page) {
            $this->assertContains($page['title'], $labels);
        }
        $this->assertContains('Switch to dark mode', $labels);
    }

    public function test_previous_and_next_follow_the_sidebar_order(): void
    {
        $slugs = array_keys(Docs::pages());
        [$previous, $next] = Docs::around($slugs[2]);
        $this->assertSame($slugs[1], $previous['slug']);
        $this->assertSame($slugs[3], $next['slug']);
        $this->assertNull(Docs::around($slugs[0])[0]);
        $this->assertNull(Docs::around(end($slugs))[1]);
    }

    public function test_the_highlighter_escapes_and_leaves_emails_alone(): void
    {
        $out = Highlighter::blade('<p class="a">Write to maria@example.com &amp; <b>@if</b></p>');
        $this->assertStringContainsString('maria@example.com &amp;amp;', $out);
        $this->assertStringNotContainsString('<p', $out);
        $this->assertStringContainsString('<span class="tk-attr">class</span>', $out);
    }
}
