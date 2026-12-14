<x-docs.layout :page="$page">
    <x-docs.example file="tabs.sections" heading="Sections" align="start" />

    <h2>Usage</h2>
    <p>Tabs switch between sections of one thing without leaving the page: a client's visits, notes and billing. Each tab's content goes in a slot named after its key; the selected one shows first, or the first that isn't disabled. A count tells people what's inside before they open it.</p>
    <p><strong>Tabs or a segmented control?</strong> Tabs label sections of content. A <a href="{{ route('docs', 'segmented-control') }}">segmented control</a> is a setting, like a view or a density.</p>

    <h2>Tabs as pages</h2>
    <p>When every tab has an <code>href</code>, it renders a <code>&lt;nav&gt;</code> of links and marks the current one: views of the same thing that each have their own URL, like Day, Week and Month.</p>
    <x-docs.example file="tabs.pages" heading="Page tabs" align="start" />

    <h2>Many tabs</h2>
    <p>When tabs don't fit (on a phone, say), the row scrolls sideways rather than wrapping. Keep labels short, and put the tabs people use most first.</p>

    <h2>Events</h2>
    <p><code>tabs:change</code> fires with <code>{ name }</code> when a tab opens; <code>dsTabs.select(el, name)</code> opens one from code.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>It follows the ARIA tabs pattern: Tab reaches the selected tab, Left and Right move between tabs and open them, Home and End jump to the ends, and Tab again moves into the panel.</li>
        <li><code>label</code> names the tab list for screen readers ("Client").</li>
        <li>Page tabs are links with <code>aria-current="page"</code>, since they really do go to another page.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="tabs" />
</x-docs.layout>
