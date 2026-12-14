<x-docs.layout :page="$page">
    <x-docs.example file="empty-state.first" heading="First use" />

    <h2>Usage</h2>
    <p>What's shown where content would be: before there's anything, when a search or filter finds nothing, when something fails to load, or when everything's done. Say plainly what's missing, then offer one way forward.</p>
    <div class="docs-dos">
        <div class="docs-do">
            <p class="docs-do__title">Do</p>
            <ul>
                <li>Name the thing: "No clients match “Rosa”".</li>
                <li>Offer the next step: add one, clear the filters, try again.</li>
            </ul>
        </div>
        <div class="docs-do docs-do--dont">
            <p class="docs-do__title">Don't</p>
            <ul>
                <li>Apologize or joke about it.</li>
                <li>Offer more than two actions.</li>
            </ul>
        </div>
    </div>

    <h2>Kinds</h2>
    <p><code>tone="success"</code> for all done, <code>tone="danger"</code> for a failure. <code>size</code> fits it to where it is: small inside a table, list or menu; medium in a card; large for a whole page.</p>
    <x-docs.example file="empty-state.kinds" heading="Search, done and failed" />

    <h2>Accessibility</h2>
    <ul>
        <li>The title is a heading (h3 by default); set <code>heading</code> so it fits the page's outline, usually one level below the section it's in.</li>
        <li>The icon is decoration; the title says what it means.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="empty-state" />
</x-docs.layout>
