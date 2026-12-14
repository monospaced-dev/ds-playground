<x-docs.layout :page="$page">
    <h2>Requirements</h2>
    <ul>
        <li>PHP 8.2 or later, and Laravel 11, 12 or 13.</li>
        <li>No Node or build step in your app: the CSS, JavaScript and fonts are served from the package.</li>
        <li>Works with plain Blade forms and with Livewire 3 and 4.</li>
    </ul>

    <h2>Add the package</h2>
    <p>Until it's on Packagist, point Composer at the GitHub repository:</p>
    <x-docs.code lang="json" label="composer.json">
        "repositories": [
            { "type": "vcs", "url": "https://github.com/monospaced-dev/design-system" }
        ],
        "require": {
            "monospaced/design-system": "dev-main"
        }
    </x-docs.code>
    <x-docs.code lang="bash" label="Terminal">composer update monospaced/design-system</x-docs.code>
    <p>While you work on the design system and an app side by side, use a path repository instead. Changes in the package show up in the app at once:</p>
    <x-docs.code lang="json" label="composer.json">
        "repositories": [
            { "type": "path", "url": "../design-system", "options": { "symlink": true } }
        ],
        "require": {
            "monospaced/design-system": "@dev"
        }
    </x-docs.code>
    <p>Laravel discovers the service provider; there's nothing to register.</p>

    <h2>Add it to your layout</h2>
    <p><code>x-ui.assets</code> goes in the <code>&lt;head&gt;</code>: the stylesheets, <code>ds.js</code>, the font preload, and a small script that applies a saved light or dark mode before the page paints. <code>x-ui.toaster</code> goes once in the body, for toasts.</p>
    <x-docs.code label="resources/views/components/layouts/app.blade.php">
        @verbatim
        <!DOCTYPE html>
        <html lang="en" data-status-style="{{ \Monospaced\DesignSystem\Status::style() }}">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <title>{{ $title ?? config('app.name') }}</title>
            <x-ui.assets />
        </head>
        <body>
            {{ $slot }}
            <x-ui.toaster />
        </body>
        </html>
        @endverbatim
    </x-docs.code>
    <p><code>data-status-style</code> is only needed if you use <a href="{{ route('docs', 'statuses') }}">statuses</a>.</p>

    <h2>Your first form</h2>
    <x-docs.example file="install.first-form" heading="A first form" />
    <p>Fields go in <code>x-ui.form-control</code>, which wires up the label, hint and error. Validation errors from Laravel show on their own: the field reads <code>$errors</code> for its <code>name</code>, and keeps the old input.</p>

    <h2>A light and dark switch</h2>
    <p>Pages follow the device's setting until someone picks one. Any element with <code>data-theme-option</code> switches the mode and remembers it in the browser; a segmented control is the usual way:</p>
    <x-docs.example file="install.theme-switch" heading="Color mode" />

    <h2>Serving the assets yourself</h2>
    <p>By default the files are served from the package at <code>/design-system/…</code>, with a content hash in each URL so browsers cache them until they change. To serve them from <code>public/</code> or a CDN instead:</p>
    <x-docs.code lang="bash" label="Terminal">php artisan vendor:publish --tag=design-system-assets</x-docs.code>
    <p>then set <code>DESIGN_SYSTEM_SERVE_ASSETS=false</code> in <code>.env</code>, and publish again after each update.</p>

    <h2>Telling your AI agent</h2>
    <p>Add a line to your app's <code>CLAUDE.md</code> or <code>AGENTS.md</code> so coding agents read the house rules and the component catalog before they build a screen:</p>
    <x-docs.code lang="text" label="CLAUDE.md">Before building or changing a screen, read vendor/monospaced/design-system/llms.txt.</x-docs.code>
</x-docs.layout>
