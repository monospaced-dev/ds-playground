<x-docs.layout :page="$page">
    <x-docs.example file="textarea.basic" heading="Notes" />

    <h2>Usage</h2>
    <p>For anything longer than a line: notes, messages, a description. It starts at <code>rows</code> lines and grows with what's typed, in browsers that support it (Chrome, Edge, Safari 26 and later); elsewhere people can drag its corner.</p>
    <p>If there's a limit, say so in the hint ("Up to 500 characters") and validate it on the server; <code>maxlength</code> alone cuts text off without saying why.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>Put it in a form control for its label, hint and error.</li>
        <li>Enter adds a new line, as people expect; a form with a textarea needs a visible submit button.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="textarea" />
</x-docs.layout>
