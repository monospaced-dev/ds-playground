<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * The package's asset route: CSS, JS and fonts served from the package, safely.
 */
class DesignSystemTest extends TestCase
{
    public function test_the_package_serves_its_css_js_and_fonts(): void
    {
        $this->get('/design-system/css/tokens.css?v=abc')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/css; charset=utf-8')
            ->assertHeader('Cache-Control', 'immutable, max-age=31536000, public');

        $this->get('/design-system/js/ds.js')->assertOk()->assertHeader('Content-Type', 'text/javascript; charset=utf-8');
        $this->get('/design-system/fonts/Geist-Variable.woff2')->assertOk()->assertHeader('Content-Type', 'font/woff2');
    }

    public function test_the_asset_route_only_serves_known_files(): void
    {
        $this->get('/design-system/css/missing.css')->assertNotFound();
        $this->get('/design-system/css/..%2F..%2Fcomposer.json')->assertNotFound();
        $this->get('/design-system/views/components/ui/button.blade.php')->assertNotFound();
    }

    public function test_an_unknown_status_fails_loudly(): void
    {
        $this->expectException(\Illuminate\View\ViewException::class);
        $this->expectExceptionMessage('Unknown status [arrived]');

        \Illuminate\Support\Facades\Blade::render('<x-ui.status is="arrived" />');
    }

    /** Components put each attribute on its own line; collapse whitespace to compare. */
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }
}
