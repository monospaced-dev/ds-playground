<x-docs.layout :page="$page">
    <x-docs.example file="dialog.confirm" heading="Confirm" />

    <h2>Usage</h2>
    <p>A modal window for something that needs an answer before going on: confirming a cancellation, a short form. It's the native <code>&lt;dialog&gt;</code> element, so the browser traps focus, closes it on Escape, and puts it above everything else.</p>
    <p>Open it from any button with <code>command="show-modal"</code> and <code>commandfor</code> set to the dialog's id, and close it with <code>command="close"</code>. These are standard HTML attributes; <code>ds.js</code> fills them in for browsers that don't have them yet.</p>
    <div class="docs-dos">
        <div class="docs-do">
            <p class="docs-do__title">Do</p>
            <ul>
                <li>Title it with the question: "Cancel this appointment?"</li>
                <li>Name the buttons for what they do: "Keep it" and "Cancel appointment", not "No" and "Yes".</li>
            </ul>
        </div>
        <div class="docs-do docs-do--dont">
            <p class="docs-do__title">Don't</p>
            <ul>
                <li>Use a dialog for something people need to compare with the page behind it; use a <a href="{{ route('docs', 'drawer') }}">drawer</a>.</li>
                <li>Open a dialog from a dialog.</li>
            </ul>
        </div>
    </div>

    <h2>A form in a dialog</h2>
    <p>Put the form in the body and its submit button in the footer, tied with the <code>form</code> attribute.</p>
    <x-docs.example file="dialog.form" heading="Form" />
    <p>To show validation errors after a submit, render it with <code>open</code>, so it's already open when the page loads.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>The title names the dialog and the description describes it (<code>aria-labelledby</code>, <code>aria-describedby</code>).</li>
        <li>Focus moves into the dialog when it opens and back to the button that opened it when it closes.</li>
        <li><code>tone="danger"</code> adds a warning icon; it's paired with words, never color alone.</li>
        <li>With <code>:dismissible="false"</code>, the footer's buttons are the only way out; use it rarely.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="dialog" />
</x-docs.layout>
