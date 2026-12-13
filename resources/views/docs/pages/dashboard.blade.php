<x-docs.layout :page="$page">
    <x-docs.example file="blocks.dashboard" heading="Dashboard" :padded="false" />

    <h2>What it uses</h2>
    <ul>
        <li>Small <a href="{{ route('docs', 'card') }}">cards</a> for the numbers that matter this week, each with a line of context ("Up 8%"), in a grid that wraps on narrow screens.</li>
        <li>A compact <a href="{{ route('docs', 'table') }}">table</a> inside a card with no padding, with <a href="{{ route('docs', 'statuses') }}">statuses</a> for each appointment.</li>
        <li>A compact <a href="{{ route('docs', 'timeline') }}">timeline</a>, newest first, for what happened this morning.</li>
    </ul>

    <h2>Keep it short</h2>
    <p>Four numbers, one list and one feed are about as much as people read on a dashboard. Everything else belongs on its own page, one click away.</p>
</x-docs.layout>
