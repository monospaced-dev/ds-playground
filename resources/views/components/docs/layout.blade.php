@props(['page'])
@php
    [$previous, $next] = \App\Docs\Docs::around($page['slug']);
    $version = \App\Docs\Docs::version();
@endphp
<!DOCTYPE html>
<html lang="en" data-status-style="{{ \Monospaced\DesignSystem\Status::style() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $page['description'] }}">
    <title>{{ $page['title'] }} · Monospaced design system</title>
    <x-ui.assets />
    <link rel="stylesheet" href="/css/docs.css">
    <script src="/js/docs.js" defer></script>
</head>
<body class="docs">
<x-ui.app-shell>
    <x-slot:sidebar>
        <x-ui.sidebar label="Docs" :collapsible="false">
            <x-slot:header>
                <a href="{{ route('docs', 'introduction') }}" class="docs-brand">
                    <span class="docs-brand__mark" aria-hidden="true"></span>
                    <span class="sidebar__label">Monospaced</span>
                </a>
                @if ($version)
                    <span class="docs-version sidebar__label">v{{ $version }}</span>
                @endif
            </x-slot:header>

            @foreach (config('docs.sections') as $section => $items)
                <x-ui.sidebar-section :title="$section">
                    @foreach ($items as $slug => $item)
                        <x-ui.sidebar-item :href="route('docs', $slug)" :current="$slug === $page['slug']">{{ $item['title'] }}</x-ui.sidebar-item>
                    @endforeach
                </x-ui.sidebar-section>
            @endforeach

            <x-ui.sidebar-section title="Playground">
                <x-ui.sidebar-item :href="route('preview')">Old demo pages</x-ui.sidebar-item>
            </x-ui.sidebar-section>
        </x-ui.sidebar>
    </x-slot:sidebar>

    <x-slot:topbar>
        <a href="{{ route('docs', 'introduction') }}" class="docs-brand">
            <span class="docs-brand__mark" aria-hidden="true"></span>
            <span>Monospaced</span>
        </a>
        <x-ui.icon-button variant="ghost" aria-label="Search docs" command="show-modal" commandfor="palette" class="docs-topbar-search"><x-icon.search /></x-ui.icon-button>
    </x-slot:topbar>

    <div class="docs-bar">
        <button type="button" class="docs-search" command="show-modal" commandfor="palette">
            <x-icon.search class="docs-search__icon" aria-hidden="true" />
            <span>Search docs…</span>
            <kbd class="docs-search__kbd" data-hotkey-label>⌘K</kbd>
        </button>
        <div class="docs-bar__end">
            <x-ui.button variant="ghost" size="small" href="https://github.com/monospaced-dev/design-system">GitHub</x-ui.button>
            <x-ui.segmented-control label="Color mode" name="color_mode" size="small" :options="[
                'light' => ['label' => 'Light', 'icon' => 'sun', 'iconOnly' => true, 'attributes' => ['data-theme-option' => 'light']],
                'dark' => ['label' => 'Dark', 'icon' => 'moon', 'iconOnly' => true, 'attributes' => ['data-theme-option' => 'dark']],
                'system' => ['label' => 'System', 'icon' => 'monitor', 'iconOnly' => true, 'attributes' => ['data-theme-option' => 'system']],
            ]" />
        </div>
    </div>

    <div class="docs-body">
        <article class="docs-article" data-docs-article>
            <header class="docs-header">
                <p class="docs-eyebrow">{{ $page['section'] }}</p>
                <h1 class="docs-title">{{ $page['title'] }}</h1>
                <p class="docs-lead">{{ $page['description'] }}</p>
                @if ($page['component'])
                    <p class="docs-meta"><code>&lt;x-ui.{{ $page['component'] }}&gt;</code></p>
                @endif
            </header>

            {{ $slot }}

            <nav class="docs-pager" aria-label="More docs">
                @if ($previous)
                    <a href="{{ $previous['url'] }}" class="docs-pager__link" rel="prev">
                        <span class="docs-pager__hint">Previous</span>
                        <span class="docs-pager__title"><x-icon.chevron-left class="docs-pager__icon" aria-hidden="true" />{{ $previous['title'] }}</span>
                    </a>
                @endif
                @if ($next)
                    <a href="{{ $next['url'] }}" class="docs-pager__link docs-pager__link--next" rel="next">
                        <span class="docs-pager__hint">Next</span>
                        <span class="docs-pager__title">{{ $next['title'] }}<x-icon.chevron-right class="docs-pager__icon" aria-hidden="true" /></span>
                    </a>
                @endif
            </nav>
        </article>

        <aside class="docs-outline" aria-labelledby="docs-outline-title" hidden data-docs-outline>
            <p class="docs-outline__title" id="docs-outline-title">On this page</p>
            <ol class="docs-outline__list" data-docs-outline-list></ol>
        </aside>
    </div>
</x-ui.app-shell>

<x-ui.command-palette id="palette" placeholder="Search the docs…" :items="\App\Docs\Docs::searchItems()" />
<x-ui.toaster />
</body>
</html>
