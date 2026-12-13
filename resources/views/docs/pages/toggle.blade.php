<x-docs.layout :page="$page">
    <x-docs.example file="toggle.settings" heading="Settings" />

    <h2>Usage</h2>
    <p>A toggle is a switch for settings that take effect as soon as they change: reminders on or off, accepting online bookings. In a form that's submitted with a button, a <a href="{{ route('docs', 'checkbox') }}">checkbox</a> is clearer, because nothing happens until you submit.</p>
    <p><code>align="end"</code> puts the switch after the text, the usual layout for a list of settings.</p>

    <h2>Saving right away</h2>
    <p>In Livewire, bind it with <code>wire:model.live</code> and save in <code>updated…()</code>, then confirm with a toast:</p>
    <x-docs.example file="toggle.livewire" heading="Saves on change" />
    <x-docs.code>
        @verbatim
        <x-ui.toggle label="Accept online bookings" align="end" wire:model.live="onlineBooking" />
        @endverbatim
    </x-docs.code>

    <h2>Accessibility</h2>
    <ul>
        <li>It's a checkbox with <code>role="switch"</code>: screen readers say "on" and "off", and Space switches it.</li>
        <li>The label says what's switched on, not the action: "Text reminders", not "Turn on text reminders".</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="choice" :except="['kind', 'card', 'indeterminate', 'aside']" />
</x-docs.layout>
