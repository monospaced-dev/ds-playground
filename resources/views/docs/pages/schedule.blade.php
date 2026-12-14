<x-docs.layout :page="$page">
    <x-docs.example file="schedule.day" heading="A day" :padded="false" />

    <h2>Usage</h2>
    <p>A time grid for a day or a week. Columns are whatever you're scheduling across: stylists, rooms, or days. Put <code>x-ui.schedule-event</code> inside for each appointment or block.</p>
    <ul>
        <li><code>now</code> draws the current-time line; leave it out on other days.</li>
        <li><code>closed</code> hatches times that can't be booked: breaks, off hours.</li>
        <li>An event with <code>href</code> is a link; otherwise it's a button, so give it <code>popovertarget</code>, <code>command</code> or <code>onclick</code> to open a menu or drawer.</li>
        <li><code>muted</code> fades finished or cancelled events.</li>
        <li>Times snap to 5 minutes. Events that overlap in one column take a <code>lane</code> each and sit side by side.</li>
    </ul>

    <h2>Booking an empty time</h2>
    <p>With <code>slots</code>, empty time is clickable in steps of <code>step</code> minutes, and <code>schedule:slot</code> fires with the column and time:</p>
    <x-docs.code lang="js">
        schedule.addEventListener('schedule:slot', (event) => {
            const { column, time } = event.detail; // "ana", "11:30"
            dsDrawer.open('new-appointment', `/appointments/create?stylist=${column}&time=${time}`);
        });
    </x-docs.code>

    <h2>Accessibility</h2>
    <ul>
        <li>The grid is a named region; each event is a link or button that reads its title, time, details and column ("Maria Lopez, 9:30 AM – 12:30 PM, Balayage, Ana Reyes").</li>
        <li>Empty slots are buttons named for what they do: "Book Ana Reyes at 11:30 AM".</li>
        <li>On narrow screens the grid scrolls sideways; the column headers stay at the top while it scrolls down.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="schedule" />
    <h3>Schedule event</h3>
    <x-docs.props of="schedule-event" />
</x-docs.layout>
