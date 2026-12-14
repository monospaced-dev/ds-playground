<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_site_opens_on_the_docs(): void
    {
        $this->get('/')->assertRedirect('/docs');
        $this->get('/docs')->assertRedirect('/docs/introduction');
    }

    public function test_the_old_demo_pages_are_gone(): void
    {
        foreach (['/preview', '/forms', '/combobox', '/overlays', '/data', '/calendar', '/board', '/gallery', '/example', '/search'] as $uri) {
            $this->get($uri)->assertNotFound();
        }
    }
}
