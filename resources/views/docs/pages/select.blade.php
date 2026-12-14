<x-docs.layout :page="$page">
    <x-docs.example file="select.basic" heading="Select" />

    <h2>Usage</h2>
    <p>A native <code>&lt;select&gt;</code>, styled to match the text input. It's native on purpose: phones show their own picker, and keyboard and screen reader support come for free.</p>
    <ul>
        <li><strong>Up to about 10 options</strong>: a select.</li>
        <li><strong>Many options, or people know what they're looking for</strong>: a <a href="{{ route('docs', 'combobox') }}">combobox</a>, where they type to filter.</li>
        <li><strong>2–5 options that should all be visible</strong>: <a href="{{ route('docs', 'radio') }}">radios</a> or a <a href="{{ route('docs', 'segmented-control') }}">segmented control</a>.</li>
    </ul>

    <h2>Groups</h2>
    <p>Pass <code>options</code> for a simple list, or write <code>&lt;option&gt;</code> and <code>&lt;optgroup&gt;</code> in the slot.</p>
    <x-docs.example file="select.groups" heading="Groups" />

    <h2>Accessibility</h2>
    <ul>
        <li>The placeholder is a first, unselectable option, so a required select can't be left on it.</li>
        <li>Arrow keys change the value; on Windows they do so without opening the list, as with any native select.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="select" />
</x-docs.layout>
