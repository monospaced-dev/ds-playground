<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * The design system's docs/components.md is generated from its Blade files. If a component
 * changes and the catalog isn't rebuilt, AI agents (and people) read stale props. This fails
 * until `php scripts/build-catalog.php` is run in the design-system package.
 */
class CatalogTest extends TestCase
{
    public function test_the_component_catalog_is_up_to_date(): void
    {
        $package = base_path('vendor/monospaced/design-system');
        exec(PHP_BINARY.' '.escapeshellarg("$package/scripts/build-catalog.php").' --check 2>&1', $output, $code);

        $this->assertSame(0, $code, implode("\n", $output));
    }

    public function test_every_component_is_in_the_catalog(): void
    {
        $package = base_path('vendor/monospaced/design-system');
        $catalog = file_get_contents("$package/docs/components.md");

        foreach (glob("$package/resources/views/components/ui/*.blade.php") as $file) {
            $this->assertStringContainsString('## x-ui.'.basename($file, '.blade.php')."\n", $catalog);
        }
        $this->assertFileExists("$package/llms.txt");
        $this->assertFileExists("$package/docs/conventions.md");
    }
}
