<x-docs.layout :page="$page">
    <x-docs.example file="date-picker.basic" heading="Date" height="220px" />

    <h2>Usage</h2>
    <p>Use the date picker for any date in a form. Don't use the browser's own <code>&lt;input type="date"&gt;</code> or <code>type="time"</code>: they look different in every browser, and mixing them with this one is the first inconsistency people notice. Put it inside <code>x-ui.form-control</code> for the label, hint and error.</p>
    <p>The field posts <code>Y-m-d</code> (<code>2026-12-15</code>) under its <code>name</code>, like a native date input, so validation and old input work as usual.</p>

    <h2>A range of days</h2>
    <p><code>mode="range"</code> picks a first and last day. It posts <code>name[start]</code> and <code>name[end]</code>.</p>
    <x-docs.example file="date-picker.range" heading="Range" height="220px" />

    <h2>With a time</h2>
    <p><code>time</code> adds a column of times beside the calendar. Picking a day keeps it open on the times; picking a time closes it. It posts <code>Y-m-d\TH:i</code> (<code>2026-12-15T13:30</code>). Taken times go in <code>disabled-times</code>: they show, struck through, but can't be picked.</p>
    <x-docs.example file="date-picker.time" heading="With a time" height="220px" />

    <h2>Start and end time</h2>
    <p><code>time-range</code> is for one day with a start and an end, like blocking off an afternoon. Two time fields sit under the calendar; if the end comes before the start, the field says so. It posts <code>name[start]</code> and <code>name[end]</code>.</p>
    <x-docs.example file="date-picker.time-range" heading="Start and end time" height="220px" />

    <h2>Errors and disabled</h2>
    <x-docs.example file="date-picker.states" heading="Errors and disabled" height="260px" />

    <h2>Limiting the dates</h2>
    <ul>
        <li><code>min</code> and <code>max</code> bound the calendar (<code>:min="today()"</code>).</li>
        <li><code>disabled-weekdays</code> closes days of the week: <code>:disabled-weekdays="[0]"</code> for Sundays.</li>
        <li><code>disabled-dates</code> closes specific days (holidays, a fully booked day).</li>
        <li><code>marks</code> puts a colored dot under days, for "a few times left".</li>
    </ul>

    <h2>Listening for changes</h2>
    <p>The picker fires <code>date-picker:change</code> when the date or time changes. In Livewire, copy the value into a property without a round trip:</p>
    <x-docs.code lang="js" label="Livewire">
        $wire.$el.addEventListener('date-picker:change', (event) => {
            if (!event.target.closest('[data-visit]')) return;
            $wire.set('visit', event.detail.value, false);
        });
    </x-docs.code>
    <p>The picker passes only <code>class</code> and <code>style</code> to its wrapper, so wrap it in an element with a data attribute (<code>data-visit</code> above) to tell pickers apart.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>The field is a button that names the chosen date ("Tue, Dec 15, 2026"); the calendar opens in a popover and focus moves into it.</li>
        <li>Arrow keys move by day and week, Page Up and Page Down by month, Home and End to the week's ends. Up and Down move through the times.</li>
        <li>Closed days and taken times are announced as unavailable, not just shown in gray.</li>
        <li>Escape closes the popover and focus goes back to the field.</li>
    </ul>

    <h2>Props</h2>
    <p>It also takes the calendar's props: <code>min</code>, <code>max</code>, <code>disabled-weekdays</code>, <code>disabled-dates</code>, <code>marks</code>, <code>week-start</code>.</p>
    <x-docs.props of="date-picker" />
</x-docs.layout>
