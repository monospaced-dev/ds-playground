<x-docs.layout :page="$page">
    <x-docs.example file="timeline.history" heading="A booking's history" />

    <h2>Usage</h2>
    <p>What happened, in order: a booking's history, a client's activity, an audit log. Each item has a title and a time; its marker can be a dot in a tone, a small icon, or the avatar of who did it. Anything in an item's body is drawn as a card under it, for a note or a change.</p>
    <ul>
        <li><code>x-ui.timeline-day</code> puts a date heading between items.</li>
        <li><code>density="compact"</code> fits a drawer or sidebar.</li>
        <li>Give each item a <code>datetime</code> as well as the <code>time</code> people read.</li>
    </ul>

    <h2>Accessibility</h2>
    <ul>
        <li>It's a list; times are <code>&lt;time&gt;</code> elements with a machine-readable value.</li>
        <li><code>order</code> tells screen readers which way it reads (oldest or newest first); put the items in that order yourself.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="timeline" />
    <h3>Timeline item</h3>
    <x-docs.props of="timeline-item" />
</x-docs.layout>
