<x-docs.layout :page="$page">
    <x-docs.example file="blocks.staff-day" heading="Staff schedule" :padded="false" />

    <h2>What it uses</h2>
    <ul>
        <li>A <a href="{{ route('docs', 'schedule') }}">schedule</a> with a column per stylist, the current-time line, a hatched lunch break and clickable empty time.</li>
        <li>Appointments open a <a href="{{ route('docs', 'drawer') }}">drawer</a> with the details, so the day stays in view behind it. Try clicking Maria Lopez.</li>
        <li>A <a href="{{ route('docs', 'segmented-control') }}">segmented control</a> for the day and week views, and an attention <a href="{{ route('docs', 'banner') }}">banner</a> for something the whole team should know today.</li>
    </ul>

    <h2>In Livewire</h2>
    <p>Keep the drawer open across updates with <code>wire:ignore.self</code>, and load the appointment into it when an event is clicked. Empty time fires <code>schedule:slot</code> with the stylist and time, to start a booking there.</p>
</x-docs.layout>
