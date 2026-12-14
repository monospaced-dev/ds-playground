<?php

namespace App\Docs;

/** The docs site's page registry (config/docs.php): lookup, order, search items. */
final class Docs
{
    /** slug => page, each with section, slug, title, description, url */
    public static function pages(): array
    {
        $pages = [];
        foreach (config('docs.sections') as $section => $items) {
            foreach ($items as $slug => $page) {
                $pages[$slug] = $page + ['section' => $section, 'slug' => $slug, 'url' => route('docs', $slug), 'component' => null, 'keywords' => null];
            }
        }

        return $pages;
    }

    public static function find(string $slug): ?array
    {
        return self::pages()[$slug] ?? null;
    }

    /** [previous, next] page around $slug, in sidebar order */
    public static function around(string $slug): array
    {
        $slugs = array_keys(self::pages());
        $i = array_search($slug, $slugs, true);

        return [
            $i > 0 ? self::pages()[$slugs[$i - 1]] : null,
            $i !== false && $i < count($slugs) - 1 ? self::pages()[$slugs[$i + 1]] : null,
        ];
    }

    /** Items for the ⌘K command palette */
    public static function searchItems(): array
    {
        $items = [];
        foreach (self::pages() as $page) {
            $items[] = [
                'group' => $page['section'],
                'label' => $page['title'],
                'description' => $page['description'],
                'keywords' => trim(($page['keywords'] ?? '').' '.($page['component'] ? 'x-ui.'.$page['component'] : '')),
                'href' => $page['url'],
                'icon' => $page['component'] ? 'columns' : 'file',
            ];
        }
        $items[] = ['group' => 'Actions', 'label' => 'Switch to light mode', 'action' => 'theme-light', 'icon' => 'sun', 'keywords' => 'theme'];
        $items[] = ['group' => 'Actions', 'label' => 'Switch to dark mode', 'action' => 'theme-dark', 'icon' => 'moon', 'keywords' => 'theme'];

        return $items;
    }

    private static array $labels = [];

    public static function resetLabels(): void
    {
        self::$labels = [];
    }

    /** A region name not used yet on this page: "composer.json", then "composer.json (2)" */
    public static function uniqueLabel(string $name): string
    {
        $n = self::$labels[$name] = (self::$labels[$name] ?? 0) + 1;

        return $n === 1 ? $name : "$name ($n)";
    }

    /** The package version, from the top of its CHANGELOG ("0.3.1") */
    public static function version(): ?string
    {
        $file = base_path('vendor/monospaced/design-system/CHANGELOG.md');
        if (is_file($file) && preg_match('/^## (\d+\.\d+\.\d+)/m', file_get_contents($file), $m)) {
            return $m[1];
        }

        return null;
    }
}
