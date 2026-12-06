@props(['title' => 'Design system'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Design system</title>

    {{-- Set the theme before first paint so there's no flash of the wrong mode --}}
    <script>
        try {
            const mode = localStorage.getItem('color-mode');
            if (mode === 'light' || mode === 'dark') document.documentElement.setAttribute('data-color-mode', mode);
        } catch (_) {}
    </script>

    <link rel="preload" href="/fonts/Geist-Variable.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/css/tokens.css">
    <link rel="stylesheet" href="/css/button.css">
    <link rel="stylesheet" href="/css/form.css">
    <link rel="stylesheet" href="/css/choice.css">
    <link rel="stylesheet" href="/css/feedback.css">
    <link rel="stylesheet" href="/css/overlay.css">
    <link rel="stylesheet" href="/css/data.css">
    <link rel="stylesheet" href="/css/playground.css">
    <script src="/js/ds.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a href="{{ route('playground') }}" class="brand">
            <span class="brand-mark" aria-hidden="true"></span>
            <span>Design system</span>
        </a>

        <nav class="nav" aria-label="Main">
            <a href="{{ route('playground') }}" @if (request()->routeIs('playground')) aria-current="page" @endif>Buttons</a>
            <a href="{{ route('forms') }}" @if (request()->routeIs('forms')) aria-current="page" @endif>Forms</a>
            <a href="{{ route('choices') }}" @if (request()->routeIs('choices')) aria-current="page" @endif>Choices</a>
            <a href="{{ route('feedback') }}" @if (request()->routeIs('feedback')) aria-current="page" @endif>Feedback</a>
            <a href="{{ route('overlays') }}" @if (request()->routeIs('overlays')) aria-current="page" @endif>Overlays</a>
            <a href="{{ route('data') }}" @if (request()->routeIs('data')) aria-current="page" @endif>Data</a>
            <a href="{{ route('gallery') }}" @if (request()->routeIs('gallery')) aria-current="page" @endif>Gallery</a>
            <a href="{{ route('example') }}" @if (request()->routeIs('example')) aria-current="page" @endif>Example</a>
        </nav>

        <div class="header-end">
            <div class="segmented" role="group" aria-label="Color mode">
                <x-ui.icon-button variant="ghost" size="small" aria-label="Light" data-theme-option="light"><x-icon.sun /></x-ui.icon-button>
                <x-ui.icon-button variant="ghost" size="small" aria-label="Dark" data-theme-option="dark"><x-icon.moon /></x-ui.icon-button>
                <x-ui.icon-button variant="ghost" size="small" aria-label="System" data-theme-option="system"><x-icon.monitor /></x-ui.icon-button>
            </div>
        </div>
    </header>

    <main class="page">
        {{ $slot }}
    </main>

    <x-ui.toaster />

    {{-- Used by ds.js to show the loading state on submit --}}
    <template id="btn-spinner-template">
        <span class="btn__spinner" aria-hidden="true"><x-ui.spinner /></span>
    </template>
</body>
</html>
