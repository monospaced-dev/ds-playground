<x-docs.layout :page="$page">
    <x-docs.example file="description-list.details" heading="Details" />

    <h2>Usage</h2>
    <p>Labels and values about one thing: an appointment's details, a client's contact information, a setting's current state. Labels sit beside their values and stack on narrow screens; <code>layout="stacked"</code> always stacks them.</p>
    <ul>
        <li>A value can be any markup: an avatar and a name, a status, a link.</li>
        <li><code>copy</code> adds a small copy button for things people paste elsewhere: a phone number, a booking code.</li>
        <li>An empty item shows "Not set", so a missing value doesn't look like a broken page.</li>
        <li><code>dividers</code> adds a line between rows, for longer lists; <code>size="small"</code> fits drawers and sidebars.</li>
    </ul>

    <h2>Accessibility</h2>
    <ul>
        <li>It's a <code>&lt;dl&gt;</code>: screen readers announce each label with its value.</li>
        <li>Copy buttons are named after their label ("Copy phone").</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="description-list" />
    <h3>Description item</h3>
    <x-docs.props of="description-item" />
</x-docs.layout>
