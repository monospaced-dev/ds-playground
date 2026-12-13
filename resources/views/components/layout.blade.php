@props(['title' => 'Design system'])
<!DOCTYPE html>
<html lang="en" data-status-style="{{ \Monospaced\DesignSystem\Status::style() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Design system</title>

    {{-- Design system: tokens, base, component CSS, ds.js, font preload, theme before first paint --}}
    <x-ui.assets />

    {{-- This app's own page styles, and the Tweaks panel --}}
    <link rel="stylesheet" href="/css/playground.css">
    <link rel="stylesheet" href="/css/tweaks.css">
    <link rel="stylesheet" href="/css/status.css">
    <script>
        // Re-apply saved tweaks before first paint, so pages don't flash the defaults
        try {
            const css = localStorage.getItem('ds-tweaks:css');
            if (css) document.write('<style id="tweaks-style">' + css.replace(/</g, '') + '</style>');
            // The app's status style (config) is the default; a choice in Tweaks overrides it
            const html = document.documentElement;
            html.dataset.statusStyleDefault = html.dataset.statusStyle;
            const statusStyle = JSON.parse(localStorage.getItem('ds-tweaks') || '{}').statusStyle;
            if (statusStyle) html.setAttribute('data-status-style', statusStyle);
            if (localStorage.getItem('ds-tweaks:open')) document.documentElement.setAttribute('data-tweaks-open', '');
        } catch (_) {}
    </script>
    <script src="/js/tweaks.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a href="{{ route('playground') }}" class="brand">
            <span class="brand-mark" aria-hidden="true"></span>
            <span>Design system</span>
        </a>

        <nav class="nav" aria-label="Main">
            <a href="{{ route('preview') }}" @if (request()->routeIs('preview')) aria-current="page" @endif>Preview</a>
            <a href="{{ route('playground') }}" @if (request()->routeIs('playground')) aria-current="page" @endif>Buttons</a>
            <a href="{{ route('forms') }}" @if (request()->routeIs('forms')) aria-current="page" @endif>Forms</a>
            <a href="{{ route('combobox') }}" @if (request()->routeIs('combobox')) aria-current="page" @endif>Combobox</a>
            <a href="{{ route('choices') }}" @if (request()->routeIs('choices')) aria-current="page" @endif>Choices</a>
            <a href="{{ route('feedback') }}" @if (request()->routeIs('feedback')) aria-current="page" @endif>Feedback</a>
            <a href="{{ route('overlays') }}" @if (request()->routeIs('overlays')) aria-current="page" @endif>Overlays</a>
            <a href="{{ route('tabs') }}" @if (request()->routeIs('tabs')) aria-current="page" @endif>Navigation</a>
            <a href="{{ route('data') }}" @if (request()->routeIs('data')) aria-current="page" @endif>Data</a>
            <a href="{{ route('calendar') }}" @if (request()->routeIs('calendar')) aria-current="page" @endif>Calendar</a>
            <a href="{{ route('board') }}" @if (request()->routeIs('board')) aria-current="page" @endif>Board</a>
            <a href="{{ route('sidebar') }}">Sidebar</a>
            <a href="{{ route('gallery') }}" @if (request()->routeIs('gallery')) aria-current="page" @endif>Gallery</a>
            <a href="{{ route('example') }}" @if (request()->routeIs('example')) aria-current="page" @endif>Example</a>
        </nav>

        <div class="header-end">
            <x-ui.icon-button variant="ghost" size="small" aria-label="Search" data-tooltip-shortcut="⌘K" command="show-modal" commandfor="palette"><x-icon.search /></x-ui.icon-button>
            <x-ui.button variant="ghost" size="small" data-tweaks-toggle aria-controls="tweaks" aria-expanded="false">
                <x-slot:leading>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M2.5 4.5h6M11.5 4.5h2M2.5 11.5h2M7.5 11.5h6"/><circle cx="10" cy="4.5" r="1.5"/><circle cx="6" cy="11.5" r="1.5"/></svg>
                </x-slot:leading>
                Tweaks
            </x-ui.button>
            <x-ui.segmented-control label="Color mode" name="color_mode" size="small" :options="[
                'light' => ['label' => 'Light', 'icon' => 'sun', 'iconOnly' => true, 'attributes' => ['data-theme-option' => 'light']],
                'dark' => ['label' => 'Dark', 'icon' => 'moon', 'iconOnly' => true, 'attributes' => ['data-theme-option' => 'dark']],
                'system' => ['label' => 'System', 'icon' => 'monitor', 'iconOnly' => true, 'attributes' => ['data-theme-option' => 'system']],
            ]" />
        </div>
    </header>

    <main class="page">
        {{ $slot }}
    </main>


    {{-- Search and commands on every page: ⌘K, or the search button in the header --}}
    <x-ui.command-palette id="palette" :source="route('search')" :items="[
                ['group' => 'Pages', 'label' => 'Preview', 'description' => 'Today at Downtown Studio', 'href' => route('preview'), 'icon' => 'monitor'],
                ['group' => 'Pages', 'label' => 'Buttons', 'description' => 'Button playground', 'href' => route('playground'), 'icon' => 'plus'],
                ['group' => 'Pages', 'label' => 'Forms', 'description' => 'Text inputs, selects, file upload', 'href' => route('forms'), 'icon' => 'list'],
                ['group' => 'Pages', 'label' => 'Combobox', 'description' => 'Search and pick', 'href' => route('combobox'), 'icon' => 'search'],
                ['group' => 'Pages', 'label' => 'Choices', 'description' => 'Checkboxes, radios, toggles', 'href' => route('choices'), 'icon' => 'check'],
                ['group' => 'Pages', 'label' => 'Feedback', 'description' => 'Banners, toasts, empty states, loading', 'href' => route('feedback'), 'icon' => 'bell'],
                ['group' => 'Pages', 'label' => 'Overlays', 'description' => 'Dialogs, drawers, menus, tooltips', 'href' => route('overlays'), 'icon' => 'copy'],
                ['group' => 'Pages', 'label' => 'Navigation', 'description' => 'Tabs, segmented control, stepper, pagination', 'href' => route('tabs'), 'icon' => 'columns'],
                ['group' => 'Pages', 'label' => 'Data', 'description' => 'Tables, badges, avatars', 'href' => route('data'), 'icon' => 'list'],
                ['group' => 'Pages', 'label' => 'Calendar', 'description' => 'Booking, schedules, time slots', 'href' => route('calendar'), 'icon' => 'calendar'],
                ['group' => 'Pages', 'label' => 'Board', 'description' => 'Kanban and activity', 'href' => route('board'), 'icon' => 'columns'],
                ['group' => 'Pages', 'label' => 'Sidebar', 'description' => 'App shell with a collapsible sidebar', 'href' => route('sidebar'), 'icon' => 'sidebar'],
                ['group' => 'Pages', 'label' => 'Gallery', 'description' => 'Every button', 'href' => route('gallery'), 'icon' => 'plus'],
                ['group' => 'Pages', 'label' => 'Example', 'description' => 'A whole booking form', 'href' => route('example'), 'icon' => 'file'],
                ['group' => 'Actions', 'label' => 'New appointment', 'href' => route('example'), 'icon' => 'plus', 'keywords' => 'book booking create'],
                ['group' => 'Actions', 'label' => 'Switch to dark mode', 'action' => 'theme-dark', 'icon' => 'moon', 'keywords' => 'theme night'],
                ['group' => 'Actions', 'label' => 'Switch to light mode', 'action' => 'theme-light', 'icon' => 'sun', 'keywords' => 'theme day'],
                ['group' => 'Actions', 'label' => 'Open Tweaks', 'action' => 'tweaks', 'icon' => 'columns', 'keywords' => 'radius color settings'],
            ]" />
    <script>
        document.addEventListener("command:run", (event) => {
            const { action, item } = event.detail;
            if (action === "theme-dark" || action === "theme-light") {
                document.querySelector(`[data-theme-option="${action.slice(6)}"]`)?.click();
            } else if (action === "tweaks") {
                document.querySelector("[data-tweaks-toggle]")?.click();
            } else if (action === "client") {
                toast(`Opened ${item.label}`);
            }
        });
    </script>

    <x-tweaks />

    <x-ui.toaster />
</body>
</html>
