<x-docs.layout :page="$page">
    <x-docs.example file="form-control.basic" heading="Fields" />

    <h2>Usage</h2>
    <p>Every field goes inside a form control. It gives the field a visible label tied to the input, an optional hint, and the validation message, and passes <code>name</code>, <code>id</code>, <code>required</code> and <code>disabled</code> down so you don't repeat them.</p>
    <div class="docs-dos">
        <div class="docs-do">
            <p class="docs-do__title">Do</p>
            <ul>
                <li>Mark the few optional fields with <code>optional</code>; leave the required ones unmarked.</li>
                <li>Use the hint for what helps people fill it in: a format, why you're asking.</li>
            </ul>
        </div>
        <div class="docs-do docs-do--dont">
            <p class="docs-do__title">Don't</p>
            <ul>
                <li>Use the placeholder as the label: it disappears as soon as people type.</li>
                <li>Put instructions only in a tooltip.</li>
            </ul>
        </div>
    </div>

    <h2>Validation</h2>
    <p>By default the message comes from Laravel's <code>$errors</code> for the field's <code>name</code> (dots for arrays: <code>items.0.qty</code>), and the input keeps the old value. Pass <code>error="…"</code> to show a message yourself, or <code>:error="false"</code> to never show one.</p>
    <x-docs.example file="form-control.error" heading="Error and disabled" />
    <p>An invalid field gets <code>aria-invalid</code>, and the message is tied to it with <code>aria-describedby</code>, so screen readers read it with the field.</p>

    <h2>What goes inside</h2>
    <ul>
        <li><a href="{{ route('docs', 'text-input') }}">Text input</a>, <a href="{{ route('docs', 'textarea') }}">Textarea</a>, <a href="{{ route('docs', 'select') }}">Select</a>, <a href="{{ route('docs', 'combobox') }}">Combobox</a>, <a href="{{ route('docs', 'date-picker') }}">Date picker</a>, <a href="{{ route('docs', 'file-upload') }}">File upload</a>.</li>
        <li>Checkboxes, radios and toggles in a set go in a <a href="{{ route('docs', 'radio') }}">choice group</a> instead: it's a <code>&lt;fieldset&gt;</code> with a legend.</li>
    </ul>

    <h2>Accessibility</h2>
    <ul>
        <li>The label is a real <code>&lt;label for&gt;</code>: clicking it focuses the field, and it's the field's accessible name.</li>
        <li>The hint and error are linked with <code>aria-describedby</code>; the error also has an icon, so it isn't shown by color alone.</li>
        <li><code>required</code> sets the attribute on the input but adds no asterisk; marking optional fields instead keeps forms calmer.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="form-control" />
</x-docs.layout>
