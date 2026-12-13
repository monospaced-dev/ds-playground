@php
    $shadows = [['xs', 'Fields and buttons at rest'], ['sm', 'Cards'], ['md', 'Menus, popovers, hovered cards'], ['lg', 'Dialogs, drawers, the command palette']];
    $durations = [['instant', '80ms', 'Press feedback'], ['fast', '140ms', 'Hover and color changes'], ['base', '200ms', 'Menus, popovers, tooltips'], ['slow', '280ms', 'Dialogs, drawers, page-level']];
    $easings = [['out', 'Things entering: the default'], ['inOut', 'Things moving across the screen'], ['in', 'Things leaving'], ['spring', 'Small accents only: toggles and checks']];
@endphp
<x-docs.layout :page="$page">
    <p>Shadows say how far something sits above the page; motion says where it came from. Both stay small: nothing bounces, and nothing moves more than it needs to.</p>

    <h2>Shadows</h2>
    <div class="docs-swatches">
        @foreach ($shadows as [$name, $use])
            <div class="docs-shadow" style="box-shadow: var(--shadow-{{ $name }})">
                <code>--shadow-{{ $name }}</code>
                <span class="docs-note">{{ $use }}</span>
            </div>
        @endforeach
    </div>
    <p>Each shadow starts with a 1px ring, so edges hold up on any background. In dark mode the shadows are deeper and a faint top highlight (<code>--shadow-inset-highlight</code>) gives filled buttons their edge.</p>

    <h2>Durations</h2>
    <div class="docs-motion" data-motion-demo>
        @foreach ($durations as [$name, $value, $use])
            <div class="docs-motion__row">
                <code>--duration-{{ $name }}</code>
                <span class="docs-note">{{ $value }} · {{ $use }}</span>
                <span class="docs-motion__track"><span class="docs-motion__dot" style="transition-duration: var(--duration-{{ $name }})"></span></span>
            </div>
        @endforeach
    </div>
    <x-ui.button size="small" data-motion-play>Play</x-ui.button>

    <h2>Easing</h2>
    <ul>
        @foreach ($easings as [$name, $use])
            <li><code>--easing-{{ $name }}</code>: {{ $use }}</li>
        @endforeach
    </ul>
    <x-docs.code lang="css">
        .panel {
            transition: translate var(--duration-slow) var(--easing-out);
        }
    </x-docs.code>

    <h2>Reduced motion</h2>
    <p>When someone has asked their device for less motion, the components drop movement and keep only fades and color changes. Do the same in your own CSS:</p>
    <x-docs.code lang="css">
        @@media (prefers-reduced-motion: reduce) {
            .panel { transition-property: opacity; }
        }
    </x-docs.code>
</x-docs.layout>
