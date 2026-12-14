@php
    $space = [1 => 4, 2 => 8, 3 => 12, 4 => 16, 5 => 24, 6 => 32, 7 => 40, 8 => 48, 9 => 64, 10 => 80];
    $radii = [['small', '4px', 'Checkboxes, chips'], ['medium', '7px', 'Buttons and fields'], ['large', '10px', 'Menus, popovers, example boxes'], ['xlarge', '14px', 'Cards and dialogs'], ['full', '9999px', 'Avatars, badges, pills']];
    $controls = [['small', '28px', 'Dense tables, toolbars'], ['medium', '32px', 'The default'], ['large', '40px', 'Touch-first and sign-in pages']];
@endphp
<x-docs.layout :page="$page">
    <p>Spacing comes from one scale on a 4px grid. Fewer, larger steps keep layouts consistent: if a gap looks wrong, move a whole step rather than nudging by a pixel.</p>

    <h2>Space</h2>
    <div class="docs-scale">
        @foreach ($space as $step => $px)
            <div class="docs-scale__row">
                <code>--space-{{ $step }}</code>
                <span class="docs-scale__px">{{ $px }}px</span>
                <span class="docs-scale__bar" style="width: var(--space-{{ $step }})"></span>
            </div>
        @endforeach
    </div>
    <ul>
        <li><strong>2–3 (8–12px)</strong> inside a component: icon to label, label to field.</li>
        <li><strong>4–5 (16–24px)</strong> between fields in a form, and the padding of a card.</li>
        <li><strong>6–8 (32–48px)</strong> between sections of a page.</li>
    </ul>

    <h2>Radius</h2>
    <div class="docs-swatches">
        @foreach ($radii as [$name, $value, $use])
            <div class="docs-radius">
                <span class="docs-radius__box" style="border-radius: var(--radius-{{ $name }})"></span>
                <code>--radius-{{ $name }}</code>
                <span class="docs-note">{{ $value }} · {{ $use }}</span>
            </div>
        @endforeach
    </div>
    <p>Nested corners look right when the inner radius is the outer one minus the padding between them: a 14px card with 8px of padding holds 6–7px corners.</p>

    <h2>Control heights</h2>
    <p>Buttons, fields and selects share three heights, so they line up in a row.</p>
    <div class="docs-swatches">
        @foreach ($controls as [$name, $value, $use])
            <div class="docs-radius">
                <code>--control-{{ $name }}-height</code>
                <span class="docs-note">{{ $value }} · {{ $use }}</span>
            </div>
        @endforeach
    </div>
    <x-docs.example file="spacing.heights" heading="Matching heights" />
    <p>Anything tapped on a phone should be at least 24px with room around it, and 40px is better for the main actions.</p>
</x-docs.layout>
