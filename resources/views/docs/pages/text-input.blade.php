<x-docs.layout :page="$page">
    <x-docs.example file="text-input.types" heading="Types" />

    <h2>Usage</h2>
    <p>Use the right <code>type</code>, <code>autocomplete</code> and <code>inputmode</code>: phones show the matching keyboard and can fill in a name, email or phone number for people. Every attribute you add goes on the <code>&lt;input&gt;</code>.</p>
    <p>For dates and times, use the <a href="{{ route('docs', 'date-picker') }}">date picker</a> rather than <code>type="date"</code> or <code>type="time"</code>.</p>

    <h2>Icons and affixes</h2>
    <p>The <code>leading</code> and <code>trailing</code> slots take an icon or short text, like a currency or a unit. A search box in a toolbar can skip the form control if it has an <code>aria-label</code>.</p>
    <x-docs.example file="text-input.slots" heading="Leading and trailing" />

    <h2>Sizes</h2>
    <p>Medium suits most forms; small fits toolbars and dense tables; large is easier to tap on a phone. Sizes match buttons and selects of the same size.</p>
    <x-docs.example file="text-input.sizes" heading="Sizes" />

    <h2>In Livewire</h2>
    <x-docs.code>
        @verbatim
        <x-ui.form-control label="Client name" name="name">
            <x-ui.text-input wire:model.blur="name" />
        </x-ui.form-control>
        @endverbatim
    </x-docs.code>
    <p>The error for <code>name</code> shows under the field after validation, like in a plain form.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>Inside a form control, the label names the field. On its own, give it an <code>aria-label</code>.</li>
        <li>Placeholders are examples, not labels: their text is lighter and disappears on typing.</li>
        <li>Password fields never refill from old input.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="text-input" />
</x-docs.layout>
