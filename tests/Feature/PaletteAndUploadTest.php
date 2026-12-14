<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class PaletteAndUploadTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    /** A real PNG (the test PHP has no GD for fake images), optionally padded to a size in KB */
    private function png(string $name, int $padKb = 0): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'png');
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==').str_repeat("\0", $padKb * 1024));

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    private function config(string $html, string $attr): array
    {
        preg_match('/'.$attr.'="([^"]+)"/', $html, $m);

        return json_decode(html_entity_decode($m[1]), true);
    }

    public function test_the_palette_is_a_dialog_with_a_combobox_and_its_items(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.command-palette id="p" source="/search" :recent="3" :items="[[\'group\' => \'Pages\', \'label\' => \'Calendar\', \'href\' => \'/calendar\', \'icon\' => \'calendar\', \'keywords\' => \'schedule\'], [\'label\' => \'Dark\', \'action\' => \'theme-dark\', \'avatar\' => \'Ana Reyes\', \'shortcut\' => \'G D\']]" />'));

        $this->assertStringContainsString('<dialog class="command-palette" id="p" aria-label="Search and commands" closedby="any"', $html);
        $this->assertStringContainsString('data-hotkey', $html);
        $this->assertStringContainsString('role="combobox" aria-expanded="true" aria-autocomplete="list" aria-controls="p-list"', $html);
        $this->assertStringContainsString('<div class="command-palette__list" id="p-list" role="listbox" aria-label="Results"></div>', $html);

        $c = $this->config($html, 'data-command-palette');
        $this->assertSame('/search', $c['source']);
        $this->assertSame(3, $c['recent']);
        $this->assertSame(['group', 'label', 'keywords', 'href', 'icon'], array_keys($c['items'][0]));
        $this->assertStringStartsWith('<svg', trim($c['items'][0]['icon']));
        $this->assertSame(['initials' => 'AR', 'tint' => crc32('ana reyes') % 6], $c['items'][1]['avatar']);
        $this->assertSame('theme-dark', $c['items'][1]['action']);
    }

    public function test_file_upload_posts_files_with_the_form_or_ids_after_uploading(): void
    {
        $form = $this->flatten(Blade::render('<x-ui.form-control label="Documents" name="documents"><x-ui.file-upload multiple accept=".pdf" types="PDF" :max-size="5" :max-files="3" /></x-ui.form-control>'));
        $this->assertStringContainsString('<label class="form-control__label" for="documents">', $form);
        $this->assertMatchesRegularExpression('/<input type="file" class="file-upload__input" id="documents"\s+name="documents\[\]"\s+accept=".pdf"\s+multiple/', $form);
        $this->assertStringContainsString('<span class="file-upload__browse">Choose files</span> or drop them here', $form);
        $this->assertStringContainsString('<span class="file-upload__limits">PDF, up to 5 MB each, 3 files at most</span>', $form);
        $c = $this->config($form, 'data-file-upload');
        $this->assertSame(5 * 1024 * 1024, (int) $c['maxSize']);
        $this->assertSame(3, $c['maxFiles']);

        $upload = $this->flatten(Blade::render('<x-ui.form-control label="Photo" name="photo"><x-ui.file-upload accept="image/*" upload="/uploads" /></x-ui.form-control>'));
        // The file itself isn't posted; the uploaded id is
        $this->assertDoesNotMatchRegularExpression('/type="file"[^>]*name=/', $upload);
        $this->assertStringContainsString('<span data-file-upload-values hidden>', $upload);
        $this->assertSame(1, $this->config($upload, 'data-file-upload')['maxFiles']);
    }

    public function test_the_upload_endpoint_checks_the_file(): void
    {
        $ok = $this->postJson('/uploads', ['file' => $this->png('maria.png')])->assertOk();
        $this->assertMatchesRegularExpression('/^[0-9a-f]{12}$/', $ok->json('id'));
        $this->assertSame('maria.png', $ok->json('name'));

        $this->postJson('/uploads', ['file' => UploadedFile::fake()->create('notes.txt', 1, 'text/plain')])
            ->assertStatus(422)->assertJsonPath('errors.file.0', 'That’s not an image.');
        $this->postJson('/uploads', ['file' => $this->png('huge.png', 3000)])
            ->assertStatus(422)->assertJsonPath('errors.file.0', 'Too big. 2 MB at most.');
    }

}
