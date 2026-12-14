<x-docs.layout :page="$page">
    <x-docs.example file="stepper.horizontal" heading="Booking progress" align="start" />

    <h2>Usage</h2>
    <p>Shows where someone is in a task with a few fixed steps. Finished steps get a check and can show what was picked (<code>description</code>); give them an <code>href</code> and they become links back. Three to six steps; more than that, or steps that branch, want a different pattern.</p>
    <p>On phones a horizontal stepper shrinks to "Step 3 of 4 · Time", so it never squeezes.</p>

    <h2>Vertical</h2>
    <p>For setup checklists and longer tasks down the side of a page.</p>
    <x-docs.example file="stepper.vertical" heading="Vertical" align="start" />

    <h2>Accessibility</h2>
    <ul>
        <li>It's a list in a <code>&lt;nav&gt;</code> named by <code>label</code>; the current step has <code>aria-current="step"</code>.</li>
        <li>A finished step says so in its text for screen readers ("Service, done"), not only with the check mark.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="stepper" />
</x-docs.layout>
