<x-docs.layout :page="$page">
    <x-docs.example file="segmented-control.basic" heading="View" />

    <h2>Usage</h2>
    <p>Pick one of two to five options that sit side by side: a view, a mode, a density. It's built on radio inputs, so it posts with a form, and arrow keys move between options.</p>
    <p><strong>Tabs or a segmented control?</strong> Tabs label sections of content. A segmented control is a setting. If it switches what's shown below it and the options are words, prefer <a href="{{ route('docs', 'tabs') }}">tabs</a>.</p>

    <h2>Sizes and full width</h2>
    <x-docs.example file="segmented-control.variants" heading="Small and full width" />
    <p>Options can be icon only (<code>'iconOnly' =&gt; true</code>): the label becomes the tooltip and the accessible name, as in the light and dark switch at the top of this page.</p>

    <h2>As links</h2>
    <p>When every option has an <code>href</code>, it renders links instead and marks the current one: a switch between pages, like Day, Week and Month views.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>The <code>label</code> names the group for screen readers ("View: List, 1 of 3, selected").</li>
        <li>Tab reaches the selected option; arrow keys move and select, like radios.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="segmented-control" />
</x-docs.layout>
