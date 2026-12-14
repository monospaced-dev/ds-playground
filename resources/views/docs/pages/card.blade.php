<x-docs.layout :page="$page">
    <x-docs.example file="card.cards" heading="Cards" />

    <h2>Usage</h2>
    <p>A raised surface that groups one thing: a section of a page, a record, a number. <code>title</code> and <code>description</code> make a header; the <code>actions</code> slot puts buttons in it, and <code>footer</code> adds an action bar along the bottom.</p>
    <ul>
        <li><strong>raised</strong> (the default) for most cards; <strong>muted</strong> for a tinted panel, like a tip; <strong>outline</strong> for a quiet hairline.</li>
        <li>With <code>href</code>, the title becomes a link that covers the whole card, and the card lifts on hover.</li>
        <li>With <code>status</code>, the card takes the status's color in the edge style and recedes once the status has ended.</li>
    </ul>
    <p>Don't nest cards in cards; use a muted panel or a divider inside instead.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>A card with a title is named by it (<code>aria-labelledby</code>). Set <code>heading</code> so the title fits the page's outline.</li>
        <li>A linked card is one link, named by its title, so screen reader users don't hear every line of it as a link.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="card" />
</x-docs.layout>
