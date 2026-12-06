<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Renders every playground page and drives the booking form, so a broken
 * component shows up as a failing test instead of a blank page.
 */
class DesignSystemTest extends TestCase
{
    public static function pages(): array
    {
        return [
            'buttons' => ['/'],
            'buttons with every option' => ['/?variant=danger&size=large&leading=calendar&trailing=chevron-down&loading=1&block=1'],
            'forms' => ['/forms'],
            'forms: invalid select' => ['/forms?control=select&invalid=1&optional=1&size=large'],
            'forms: disabled textarea' => ['/forms?control=textarea&disabled=1'],
            'choices' => ['/choices'],
            'gallery' => ['/gallery'],
            'example' => ['/example'],
        ];
    }

    /** @dataProvider pages */
    public function test_page_renders(string $uri): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertDontSee('Undefined variable');
    }

    public function test_form_control_ties_label_hint_and_input_together(): void
    {
        $html = $this->flatten($this->get('/example')->getContent());

        $this->assertStringContainsString('for="email"', $html);
        $this->assertStringContainsString('id="email" name="email"', $html);
        $this->assertStringContainsString('aria-describedby="email-hint"', $html);
    }

    public function test_choice_groups_render_as_fieldsets_with_generated_ids(): void
    {
        $html = $this->flatten($this->get('/choices')->getContent());

        $this->assertStringContainsString('<fieldset', $html);
        $this->assertStringContainsString('id="c_addons-treatment" name="c_addons[]" value="treatment"', $html);
        $this->assertStringContainsString('id="t_notify-sms" name="t_notify[]"', $html);
        $this->assertStringContainsString('role="switch"', $html);
    }

    public function test_standalone_error_is_shown_not_leaked_as_an_attribute(): void
    {
        $this->get('/choices')
            ->assertSee('id="c_terms-error"', false)
            ->assertDontSee('error="Accept', false);
    }

    public function test_empty_booking_shows_every_error_and_keeps_what_was_picked(): void
    {
        $response = $this->from('/example')->followingRedirects()->post('/example', [
            'addons' => ['Gloss'],
        ]);

        $response->assertOk();
        foreach (['name', 'email', 'service', 'stylist', 'policy'] as $field) {
            $response->assertSee("id=\"{$field}-error\"", false);
        }
        $response->assertSee('Choose a stylist, or first available.');
        $response->assertSee('aria-invalid="true"', false);
        // the add-on the user ticked is still ticked
        $this->assertMatchesRegularExpression('/id="addons-gloss"[^>]*checked/', $response->getContent());
        // the reminders toggle was off in the submission, so it stays off
        $this->assertDoesNotMatchRegularExpression('/id="reminders"[^>]*checked/', $response->getContent());
    }

    public function test_valid_booking_redirects_with_a_confirmation(): void
    {
        $this->from('/example')->followingRedirects()->post('/example', [
            'name' => 'Maria Lopez',
            'email' => 'maria@example.com',
            'service' => 'Color',
            'date' => now()->addDay()->toDateString(),
            'stylist' => 'Ana',
            'addons' => ['Gloss'],
            'reminders' => '1',
            'policy' => '1',
        ])
            ->assertOk()
            ->assertSee('Color with gloss booked for Maria Lopez with Ana')
            ->assertDontSee('id="name-error"', false);
    }

    /** Components put each attribute on its own line; collapse whitespace to compare. */
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }
}
