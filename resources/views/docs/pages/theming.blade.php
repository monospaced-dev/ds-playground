<x-docs.layout :page="$page">
    <p>Every color, size and timing in the components is a CSS custom property. Change a token and every component that uses it follows, in both color modes.</p>

    <h2>Color modes</h2>
    <p>The light and dark sets use the same token names. Which one applies:</p>
    <ul>
        <li><code>&lt;html data-color-mode="light"&gt;</code> or <code>"dark"</code>: that mode, whatever the device says.</li>
        <li>No attribute: the device's setting (<code>prefers-color-scheme</code>), and it follows changes live.</li>
    </ul>
    <p><code>ds.js</code> sets the attribute from what the person picked last (stored in the browser under <code>color-mode</code>), before the page paints, so there's no flash. Any element can be scoped too: <code>&lt;div data-color-mode="dark"&gt;</code> makes everything inside it dark.</p>
    <x-docs.example file="theming.scoped" heading="A dark area on a light page" />

    <h2>Changing a token in one app</h2>
    <p>Override tokens in your own stylesheet, after <code>x-ui.assets</code>. Override the role tokens, not the scale steps, and set both modes:</p>
    <x-docs.code lang="css" label="public/css/app.css">
        :root, [data-color-mode="light"] {
            --primary-bgColor: #1f4d3a;          /* a deep green for the main action */
            --primary-bgColor-hover: #2a6450;
            --radius-medium: 5px;
        }
        [data-color-mode="dark"] {
            --primary-bgColor: #8fd1b0;
            --primary-fgColor: #0b1f17;
        }
        @media (prefers-color-scheme: dark) {
            :root:not([data-color-mode]) {
                --primary-bgColor: #8fd1b0;
                --primary-fgColor: #0b1f17;
            }
        }
    </x-docs.code>
    <p>Check the result keeps its contrast: text on <code>--primary-bgColor</code> needs 4.5:1, and a focus ring or control edge 3:1. The <a href="{{ route('docs', 'colors') }}">Colors</a> page lists what each role is for.</p>

    <h2>Changing the design system itself</h2>
    <p>The tokens' source is JSON in the W3C Design Tokens format, in the package's <code>tokens/</code> folder. Edit it there so every app gets the change:</p>
    <ol>
        <li><code>tokens/base.json</code> holds type, spacing, radius and motion; <code>tokens/color.light.json</code> and <code>tokens/color.dark.json</code> hold color and shadow.</li>
        <li>Run <code>npm run build</code>. It writes <code>resources/css/tokens.css</code> and <code>dist/tokens.json</code>, and stops if light and dark don't define the same tokens.</li>
        <li>Commit the JSON and the generated files together; <code>npm run check</code> fails if they're out of step.</li>
    </ol>
    <x-docs.code lang="json" label="tokens/color.light.json">
        "borderColor-emphasis": {
            "$value": "#8A848B",
            "$type": "color"
        },
        "focus-outlineColor": {
            "$value": "{primary-8}",
            "$type": "color"
        }
    </x-docs.code>
    <p>A value in braces refers to another token: <code>"{primary-8}"</code> becomes <code>var(--primary-8)</code>.</p>

    <h2>How statuses look</h2>
    <p>Statuses can show as a tinted badge, a dot and a word, or a dot and a word plus a colored edge on the row or card. Pick one for the whole app in <code>config/design-system.php</code> (<code>status_style</code>), or for part of a page with <code>data-status-style</code>. See <a href="{{ route('docs', 'statuses') }}">Statuses</a>.</p>

    <h2>Changing a component in one app</h2>
    <p>If an app really needs a different version of a component, publish the views and edit the copy:</p>
    <x-docs.code lang="bash" label="Terminal">php artisan vendor:publish --tag=design-system-views</x-docs.code>
    <p>They land in <code>resources/views/vendor/design-system/components</code>, and that app stops getting fixes for them. Prefer changing the component in the package.</p>
</x-docs.layout>
