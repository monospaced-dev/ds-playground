<?php

namespace App\Docs;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;

/**
 * Renders one of the package's own markdown docs (docs/conventions.md) into a docs page, so
 * the page and the file agents read are the same text. The first heading is dropped (the page
 * has its own title), code blocks get the docs' highlighted, copyable code, and links to other
 * package docs point at GitHub.
 */
final class Markdown
{
    public const REPO = 'https://github.com/monospaced-dev/design-system/blob/main/';

    public static function package(string $path): string
    {
        $file = base_path('vendor/monospaced/design-system/'.$path);
        $text = is_file($file) ? file_get_contents($file) : '';
        $text = preg_replace('/\A# .*\R+/', '', $text);
        $html = Str::markdown($text, ['html_input' => 'escape', 'allow_unsafe_links' => false]);

        $html = preg_replace_callback('/<pre><code(?: class="language-([\w-]+)")?>(.*?)<\/code><\/pre>/s', function ($m) {
            $code = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5);

            return Blade::render('<x-docs.code :code="$code" :lang="$lang" />', ['code' => rtrim($code), 'lang' => $m[1] ?: 'text']);
        }, $html);

        $dir = trim(dirname($path), '.');

        return preg_replace_callback('/href="(?!https?:|#|mailto:)([^"]+\.md)(#[^"]*)?"/', fn ($m) => 'href="'.self::REPO.($dir ? $dir.'/' : '').$m[1].($m[2] ?? '').'"', $html);
    }
}
