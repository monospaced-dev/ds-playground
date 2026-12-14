<x-docs.layout :page="$page">
    <x-docs.example file="blocks.booking" heading="Booking" :padded="false" />

    <h2>What it uses</h2>
    <ul>
        <li>A <a href="{{ route('docs', 'stepper') }}">stepper</a> for the four steps, showing what was picked in the finished ones.</li>
        <li>An inline <a href="{{ route('docs', 'calendar') }}">calendar</a> beside <a href="{{ route('docs', 'time-slots') }}">time slots</a>: picking the day is the main step, so it isn't hidden in a date picker. Closed weekdays are struck through; nearly full times say "1 left".</li>
        <li>A muted <a href="{{ route('docs', 'card') }}">card</a> with a <a href="{{ route('docs', 'description-list') }}">description list</a> as the running summary, with Back and Continue in its footer.</li>
    </ul>

    <h2>Loading times for a day</h2>
    <p>When the day changes, load that day's slots from the server:</p>
    <x-docs.code lang="js">
        document.querySelector('[name="booking_day"]').closest('.calendar')
            .addEventListener('calendar:change', (event) => {
                dsTimeSlots.load(document.querySelector('#times'), `/booking/slots?date=${event.detail.value}`);
            });
    </x-docs.code>
    <p>On a phone the summary moves under the times, and the stepper shrinks to "Step 3 of 4 · Time".</p>
</x-docs.layout>
