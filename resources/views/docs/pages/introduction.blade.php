<x-docs.layout :page="$page">
    <p>Monospaced is a design system for Laravel apps, built as Blade components. It borrows how GitHub's Primer is organized (tokens, then components, then docs) and has its own look: quiet surfaces, one strong color, and type that does most of the work.</p>

    <x-docs.example file="intro.hello" heading="A first form" />

    <h2>What you get</h2>
    <ul>
        <li><strong>Components as Blade tags.</strong> <code>&lt;x-ui.button&gt;</code>, <code>&lt;x-ui.date-picker&gt;</code>, <code>&lt;x-ui.table&gt;</code> and about 50 more. They render real HTML elements (a <code>&lt;button&gt;</code>, a <code>&lt;dialog&gt;</code>, radio inputs), so forms post without JavaScript and Livewire works with them as it does with any input.</li>
        <li><strong>Tokens for every decision.</strong> Colors, spacing, type, radii, shadows and motion are CSS custom properties, with a light and a dark set of the same names.</li>
        <li><strong>Accessible by default.</strong> Built for WCAG 2.2 AA: labelled fields, focus you can see, keyboard support for every widget, contrast checked in both modes, and Windows High Contrast support.</li>
        <li><strong>A small script, no build step.</strong> <code>ds.js</code> adds what HTML can't do yet (positioning menus, the command palette, drag and drop). Pages work before it loads.</li>
    </ul>

    <h2>Install</h2>
    <p>Until it's on Packagist, add the GitHub repository to your app's <code>composer.json</code>:</p>
    <x-docs.code lang="json" label="composer.json">
        "repositories": [
            { "type": "vcs", "url": "https://github.com/monospaced-dev/design-system" }
        ],
        "require": {
            "monospaced/design-system": "dev-main"
        }
    </x-docs.code>
    <x-docs.code lang="bash" label="Terminal">composer update monospaced/design-system</x-docs.code>
    <p>Laravel finds the service provider on its own. Then put the assets in your layout's <code>&lt;head&gt;</code>, and the toaster once in the page:</p>
    <x-docs.code label="resources/views/layouts/app.blade.php">
        @verbatim
        <head>
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <x-ui.assets />
        </head>
        <body>
            {{ $slot }}
            <x-ui.toaster />
        </body>
        @endverbatim
    </x-docs.code>

    <h2>Where to go next</h2>
    <div class="docs-grid">
        <a class="docs-card-link" href="{{ route('docs', 'colors') }}"><strong>Colors</strong><span>The role colors and when to use each.</span></a>
        <a class="docs-card-link" href="{{ route('docs', 'button') }}"><strong>Button</strong><span>Variants, sizes, icons and states.</span></a>
        <a class="docs-card-link" href="{{ route('docs', 'date-picker') }}"><strong>Date picker</strong><span>Dates, ranges, times and time ranges.</span></a>
    </div>

    <h2>For AI agents</h2>
    <p>The package ships an <code>llms.txt</code> that points agents to two files: <code>docs/conventions.md</code> (the house rules) and <code>docs/components.md</code> (every component, prop and default, generated from the source). In an app that uses the package, add a line to its <code>CLAUDE.md</code> or <code>AGENTS.md</code>:</p>
    <x-docs.code lang="text" label="CLAUDE.md">Before building or changing a screen, read vendor/monospaced/design-system/llms.txt.</x-docs.code>
</x-docs.layout>
