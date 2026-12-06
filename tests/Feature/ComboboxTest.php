<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Monospaced\DesignSystem\Combobox;
use Tests\TestCase;

class ComboboxTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    private function config(string $html): array
    {
        preg_match('/data-combobox="([^"]+)"/', $html, $m);

        return json_decode(html_entity_decode($m[1]), true);
    }

    public function test_the_page_loads_and_is_in_the_nav(): void
    {
        $html = $this->flatten($this->get('/combobox')->assertOk()->getContent());
        $this->assertMatchesRegularExpression('/aria-current="page"\s*>Combobox<\/a>/', $html);
    }

    public function test_the_field_is_a_labelled_combobox_that_posts_the_value_not_the_text(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.form-control label="Stylist" name="stylist" hint="Who does the service."><x-ui.combobox :options="[\'ana\' => \'Ana Reyes\', \'leo\' => \'Leo Park\']" value="leo" placeholder="Search staff" /></x-ui.form-control>'));

        $this->assertStringContainsString('<label class="form-control__label" for="stylist">', $html);
        $this->assertStringContainsString('id="stylist" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="stylist-listbox"', $html);
        $this->assertStringContainsString('value="Leo Park"', $html);
        $this->assertStringContainsString('aria-describedby="stylist-hint"', $html);
        $this->assertStringContainsString('<input type="hidden" name="stylist" value="leo" data-combobox-value>', $html);
        $this->assertStringContainsString('<div class="combobox__list" id="stylist-listbox" role="listbox"></div>', $html);
        $this->assertStringContainsString('popover="manual"', $html);
        $this->assertStringContainsString('has-value', $html);
        // The visible text field is never submitted
        $this->assertDoesNotMatchRegularExpression('/role="combobox"[^>]*name=/', $html);
    }

    public function test_options_are_normalized_with_groups_descriptions_avatars_and_disabled(): void
    {
        $options = Combobox::options([
            ['value' => 'ana', 'label' => 'Ana Reyes', 'description' => 'Color specialist', 'avatar' => true],
            ['value' => 'k', 'label' => 'Keratin', 'group' => 'Treatments', 'disabled' => true],
            ['value' => 7, 'label' => 'Downtown', 'avatar' => ['name' => 'Downtown Studio', 'square' => true]],
        ]);

        $this->assertSame(['initials' => 'AR', 'tint' => crc32('ana reyes') % 6, 'square' => false], $options[0]['avatar']);
        $this->assertSame('Color specialist', $options[0]['description']);
        $this->assertSame(['value' => 'k', 'label' => 'Keratin', 'group' => 'Treatments', 'disabled' => true], $options[1]);
        $this->assertSame('7', $options[2]['value']);
        $this->assertSame('DS', $options[2]['avatar']['initials']);
        $this->assertTrue($options[2]['avatar']['square']);

        $this->assertSame([['value' => 'Cut', 'label' => 'Cut'], ['value' => 'Color', 'label' => 'Color']], Combobox::options(['Cut', 'Color']));
    }

    public function test_a_source_combobox_sends_no_options_and_offers_create(): void
    {
        $html = Blade::render('<x-ui.combobox name="client" source="/clients/search" create="Add “:query” as a new client" aria-label="Client" />');
        $config = $this->config($html);

        $this->assertNull($config['options']);
        $this->assertSame('/clients/search', $config['source']);
        $this->assertSame('Add “:query” as a new client', $config['create']);
        $this->assertSame('No matches', $config['empty']);
    }

    public function test_the_client_search_finds_names_without_accents_and_by_phone(): void
    {
        $labels = fn ($q) => array_column($this->getJson('/combobox/clients?q='.urlencode($q))->assertOk()->json(), 'label');

        $this->assertSame(['José Martínez', 'María José Rivera'], $labels('jose'));
        $this->assertSame(['Maria Lopez'], $labels('0142'));
        $this->assertCount(8, $labels(''));
        $this->assertSame([], $labels('zzz'));
        $first = $this->getJson('/combobox/clients?q=maria')->json()[0];
        $this->assertSame(['value', 'label', 'description', 'avatar'], array_keys($first));
    }

    public function test_a_failed_submit_keeps_the_choices_and_shows_errors(): void
    {
        $this->from('/combobox')->post('/combobox', ['client' => '15', 'client_label' => 'María José Rivera', 'service' => 'keratin'])
            ->assertRedirect('/combobox')
            ->assertSessionHasErrors(['service', 'stylist']);

        $html = $this->flatten($this->withSession(['_old_input' => ['client' => '15', 'client_label' => 'María José Rivera', 'service' => 'color']])
            ->withViewErrors(['stylist' => 'Choose a stylist, or first available.'])
            ->get('/combobox')->getContent());

        // A server-searched client comes back with its label; a static service finds its own
        $this->assertStringContainsString('value="María José Rivera"', $html);
        $this->assertStringContainsString('name="client" value="15"', $html);
        $this->assertStringContainsString('name="service" value="color"', $html);
        $this->assertMatchesRegularExpression('/id="service"[^>]*value="Color"/', $html);
        $this->assertStringContainsString('Choose a stylist, or first available.', $html);
    }

    public function test_a_valid_booking_is_confirmed(): void
    {
        $this->post('/combobox', ['client' => '1', 'service' => 'balayage', 'stylist' => 'ana'])
            ->assertRedirect('/combobox')
            ->assertSessionHas('toast', 'Balayage booked for Maria Lopez');

        $this->post('/combobox', ['client' => 'new-123', 'client_label' => 'Rosa Diaz', 'service' => 'trim', 'stylist' => 'any'])
            ->assertSessionHas('toast', 'Trim booked for Rosa Diaz');
    }

    public function test_fields_inside_a_dialog_keep_their_own_id(): void
    {
        // Regression: @aware climbed past form-control and gave fields the dialog's id
        $html = $this->flatten(Blade::render('<x-ui.dialog id="reassign-dialog" title="Reassign"><x-ui.form-control label="Stylist" name="stylist"><x-ui.combobox :options="[\'Ana\']" /></x-ui.form-control><x-ui.form-control label="Note" name="note"><x-ui.text-input /></x-ui.form-control><x-ui.form-control label="Why" name="why" id="custom-why"><x-ui.textarea /></x-ui.form-control></x-ui.dialog>'));

        $this->assertMatchesRegularExpression('/<input type="text" class="text-input__field combobox__input" id="stylist"/', $html);
        $this->assertMatchesRegularExpression('/<input[^>]*id="note"/', $html);
        $this->assertStringContainsString('for="custom-why"', $html);
        $this->assertMatchesRegularExpression('/<textarea[^>]*id="custom-why"/', $html);
        $this->assertSame(1, substr_count($html, 'id="reassign-dialog"'));
    }
}
