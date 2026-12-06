{{--
    Menu — a list of actions that pops up from a button (the "⋯" menu, "Sort by").
    Built on the Popover API: top layer, closes on Escape or a click outside.
    ds.js positions it next to its button and adds arrow-key navigation.

    <x-ui.icon-button aria-label="Appointment actions" popovertarget="appt-42-menu"><x-icon.dots /></x-ui.icon-button>

    <x-ui.menu id="appt-42-menu" label="Appointment actions">
        <x-ui.menu-item>
            <x-slot:icon><x-icon.calendar /></x-slot:icon>
            Reschedule
        </x-ui.menu-item>
        <x-ui.menu-divider />
        <x-ui.menu-item danger command="show-modal" commandfor="cancel-booking">Cancel appointment</x-ui.menu-item>
    </x-ui.menu>

    Props:
      id         required, what the button's popovertarget points at
      label      names the menu for screen readers (defaults to the button's text)
      placement  bottom-start (default) | bottom-end. Flips above when there's no room below
--}}
@props([
    'id',
    'label' => null,
    'placement' => 'bottom-start',
])

<div
    id="{{ $id }}"
    popover
    role="menu"
    {{ $attributes->class(['menu']) }}
    data-placement="{{ $placement }}"
    @if (filled($label)) aria-label="{{ $label }}" @endif
>
    {{ $slot }}
</div>
