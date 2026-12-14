<x-docs.layout :page="$page">
    <x-docs.example file="badge.variants" heading="Badges" />

    <h2>Usage</h2>
    <p>A short label: "New", "Paid", "3". Keep it to one or two words. <code>dot</code> adds a small colored dot, which makes a state quicker to scan; <code>solid</code> is for the one thing on a screen that must stand out.</p>
    <p>For the states of your own records (a booking's confirmed, pending, cancelled), use <a href="{{ route('docs', 'statuses') }}">statuses</a> instead: they keep the same word and color everywhere.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>Color is never the only signal: the word says it too.</li>
        <li>A badge that's just a number needs context nearby, or a hidden label: "3 <span class="sr-only">…</span>waiting".</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="badge" />
</x-docs.layout>
