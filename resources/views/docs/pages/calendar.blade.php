<x-docs.layout :page="$page">
    <x-docs.example file="calendar.inline" heading="Calendar" />

    <h2>Usage</h2>
    <p>A month grid for choosing dates, on the page. In a form field, use the <a href="{{ route('docs', 'date-picker') }}">date picker</a>, which opens this calendar in a popover. Show the calendar inline when picking the day is the main step, like the first step of booking.</p>
    <p><code>marks</code> put a colored dot under days, with a label read to screen readers ("A few times left").</p>

    <h2>A range</h2>
    <p><code>mode="range"</code> picks a first and last day; it posts <code>name[start]</code> and <code>name[end]</code>.</p>
    <x-docs.example file="calendar.range" heading="Range" />

    <h2>Several days</h2>
    <p><code>mode="multiple"</code> picks any number of days; it posts <code>name[]</code>. <code>week-start="1"</code> starts weeks on Monday.</p>
    <x-docs.example file="calendar.multiple" heading="Multiple" />

    <h2>Showing times for a day</h2>
    <p>Listen for <code>calendar:change</code> and load that day's <a href="{{ route('docs', 'time-slots') }}">time slots</a>:</p>
    <x-docs.code lang="js">
        calendar.addEventListener('calendar:change', (event) => {
            dsTimeSlots.load(document.querySelector('#times'), `/slots?date=${event.detail.value}`);
        });
    </x-docs.code>

    <h2>Accessibility</h2>
    <ul>
        <li>It's a grid: arrow keys move by day and week, Home and End to the week's ends, Page Up and Page Down by month (with Shift, by year). Enter or Space chooses.</li>
        <li>Closed and past days are announced as unavailable and struck through, so they don't rely on gray text.</li>
        <li>The month title is a live region: moving to the next month is announced.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="calendar" />
</x-docs.layout>
