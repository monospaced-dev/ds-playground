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
                ->assertSee('Skip to content');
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
        [$previous, $next] = Docs::around('button');
        $this->assertSame('colors', $previous['slug']);
        $this->assertSame('date-picker', $next['slug']);
        $this->assertSame([null, 'colors'], [Docs::around('introduction')[0], Docs::around('introduction')[1]['slug']]);
    }

    public function test_the_highlighter_escapes_and_leaves_emails_alone(): void
    {
        $out = Highlighter::blade('<p class="a">Write to maria@example.com &amp; <b>@if</b></p>');
        $this->assertStringContainsString('maria@example.com &amp;amp;', $out);
        $this->assertStringNotContainsString('<p', $out);
        $this->assertStringContainsString('<span class="tk-attr">class</span>', $out);
    }
}
