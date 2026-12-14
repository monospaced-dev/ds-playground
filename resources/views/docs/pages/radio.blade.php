<x-docs.layout :page="$page">
    <x-docs.example file="radio.stack" heading="Radios" align="start" />

    <h2>Usage</h2>
    <p>Radios are for picking exactly one of a few options, all visible at once. Always put them in a choice group: the group's <code>label</code> becomes the legend, its <code>name</code> is shared, and <code>selected</code> sets the default (old input wins after a failed submit).</p>
    <ul>
        <li>2–5 options: radios.</li>
        <li>More than that: a <a href="{{ route('docs', 'select') }}">select</a> or <a href="{{ route('docs', 'combobox') }}">combobox</a>.</li>
        <li>A setting like a view or mode: a <a href="{{ route('docs', 'segmented-control') }}">segmented control</a>.</li>
    </ul>

    <h2>Cards</h2>
    <p><code>layout="cards"</code> with <code>card</code> options makes each option a clickable card, for choices that need more than a word: a stylist, a plan, a delivery speed.</p>
    <x-docs.example file="radio.cards" heading="Cards" align="start" />

    <h2>Inline</h2>
    <x-docs.example file="radio.inline" heading="Inline" align="start" />

    <h2>Accessibility</h2>
    <ul>
        <li>Tab moves into the group once; arrow keys move between options and select them, as in any radio group.</li>
        <li>A required group (<code>required</code>) can't be submitted with nothing picked.</li>
        <li>Card radios keep the radio visible, so the choice doesn't rely on the card's border alone.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="choice" :except="['kind', 'align', 'indeterminate']" />
    <h3>Choice group</h3>
    <x-docs.props of="choice-group" />
</x-docs.layout>
