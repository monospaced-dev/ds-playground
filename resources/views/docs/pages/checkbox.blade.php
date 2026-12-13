<x-docs.layout :page="$page">
    <x-docs.example file="checkbox.basic" heading="Checkboxes" align="start" />

    <h2>Usage</h2>
    <p>A checkbox is a yes or no that's sent with a form: agreeing to a policy, picking add-ons. For a setting that takes effect the moment it's switched, use a <a href="{{ route('docs', 'toggle') }}">toggle</a>.</p>
    <p>On its own, give it a <code>name</code>. It posts its <code>value</code> (1 by default) when checked, and nothing when not, like any HTML checkbox.</p>

    <h2>In a group</h2>
    <p>For several related options, put them in a choice group: it's a <code>&lt;fieldset&gt;</code> with one label, one hint and one error, and the checkboxes post as <code>addons[]</code>. <code>aside</code> adds a detail at the end of the row, like a price.</p>
    <x-docs.example file="checkbox.group" heading="Group" align="start" />

    <h2>Select all</h2>
    <p><code>indeterminate</code> shows the "some selected" state of a box that controls others. Tables with <code>selectable</code> do this for you.</p>
    <x-docs.example file="checkbox.select-all" heading="Select all" align="start" />

    <h2>Accessibility</h2>
    <ul>
        <li>It's a real <code>&lt;input type="checkbox"&gt;</code>: Space toggles it, and the whole label is clickable.</li>
        <li>The box's edge meets 3:1 contrast, and High Contrast mode redraws it in system colors.</li>
        <li>A group's legend is read before each option, so "Add-ons, Gloss, checkbox" makes sense on its own.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="choice" :except="['kind', 'align']" />
    <h3>Choice group</h3>
    <x-docs.props of="choice-group" />
</x-docs.layout>
