<x-docs.layout :page="$page">
    <p>16px line icons with a 1.5px stroke, drawn in <code>currentColor</code> so they take the color of the text around them. Click one to copy its tag.</p>

    <div class="docs-icons">
        @foreach (\Monospaced\DesignSystem\Catalog::icons() as $icon)
            <button type="button" class="docs-icon" data-copy-text="&lt;x-icon.{{ $icon }} /&gt;" aria-label="Copy &lt;x-icon.{{ $icon }} /&gt;">
                <x-dynamic-component :component="'icon.'.$icon" class="docs-icon__svg" aria-hidden="true" />
                <span class="docs-icon__name">{{ $icon }}</span>
            </button>
        @endforeach
    </div>

    <h2>Using icons</h2>
    <p>Icons have <strong>no size of their own</strong>. Inside a button's <code>leading</code> or <code>trailing</code> slot, an icon button, a field's visual or a sidebar item, they're sized for you. Anywhere else, give them a class with a width and height, or they fill their container.</p>
    <x-docs.example file="icons.sizing" heading="Sizing icons" />

    <h2>Accessibility</h2>
    <ul>
        <li>An icon next to a word is decoration: add <code>aria-hidden="true"</code>.</li>
        <li>An icon on its own needs a name. Use <code>x-ui.icon-button</code> with an <code>aria-label</code>, which also shows as a tooltip.</li>
        <li>Never let an icon be the only sign of a state: a warning icon goes with a message.</li>
    </ul>

    <h2>Adding an icon</h2>
    <p>Add a Blade file to the package's <code>resources/views/components/icon/</code>: a 16×16 <code>viewBox</code>, <code>fill="none"</code>, <code>stroke="currentColor"</code>, <code>stroke-width="1.5"</code>, rounded caps and joins, and <code>@{{ $attributes }}</code> on the <code>&lt;svg&gt;</code>. It shows up here and in the catalog on its own.</p>
</x-docs.layout>
