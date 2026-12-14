<x-docs.layout :page="$page">
    <x-docs.example file="time-slots.basic" heading="Time slots" align="start" />

    <h2>Usage</h2>
    <p>Pick a start time from what's open. Pass the times in <code>slots</code>, or generate them with <code>from</code>, <code>to</code> and <code>every</code>. Taken times in <code>booked</code> are struck through and skipped; <code>limited</code> shows "1 left" so people decide faster. With <code>duration</code>, the chosen slot's end time shows underneath.</p>
    <p>Times are grouped into Morning, Afternoon and Evening; <code>:group="false"</code> turns that off.</p>

    <h2>Nothing open</h2>
    <p>The <code>none</code> slot replaces the empty message, for example to offer a waitlist.</p>
    <x-docs.example file="time-slots.empty" heading="Nothing open" align="start" />

    <h2>Loading a day's times</h2>
    <p><code>dsTimeSlots.load(container, url)</code> fills a container from an endpoint that renders this component, with placeholders while it waits and a Try again button if it fails. Pair it with a <a href="{{ route('docs', 'calendar') }}">calendar</a>.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>They're radio inputs in a fieldset: arrow keys move through times, and screen readers hear "9:30 AM, 3 of 12".</li>
        <li>Booked times are announced as unavailable rather than only shown struck through.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="time-slots" />
</x-docs.layout>
