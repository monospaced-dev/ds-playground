<x-docs.layout :page="$page">
    <x-docs.example file="loading.skeleton" heading="Skeletons" />

    <h2>Usage</h2>
    <p>Skeletons hold the place of content that's on its way, in its shape, so nothing jumps when it arrives. Wrap them in <code>x-ui.loading</code>, which tells screen readers what's loading. Swap the whole thing for the content when it's there.</p>
    <ul>
        <li>Shapes: <code>line</code> (with <code>lines</code> for a paragraph), <code>title</code>, <code>circle</code> (an avatar), <code>rect</code> and <code>button</code>.</li>
        <li>They fade in after 150ms, so a fast load never flashes them.</li>
        <li>Keep them close to the real layout: the same rows and heights.</li>
    </ul>

    <h2>Spinners</h2>
    <p>For a short wait with no layout to hint at, like saving. A spinner is sized by what holds it and drawn in the text color. Buttons have their own with <code>loading</code>.</p>
    <x-docs.example file="loading.spinner" heading="Spinner" />

    <h2>Accessibility</h2>
    <ul>
        <li>Screen readers hear the label once ("Loading appointments"); the placeholders inside are hidden from them.</li>
        <li>With reduced motion, skeletons stop shimmering and stay still.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="loading" />
    <h3>Skeleton</h3>
    <x-docs.props of="skeleton" />
</x-docs.layout>
