<x-docs.layout :page="$page">
    <x-docs.example file="toast.js" heading="Toasts" />

    <h2>Usage</h2>
    <p>A short message that confirms something just happened: "Settings saved", "Maria checked in". It shows at the bottom of the screen and leaves on its own. For something people need to see while they're on the page, use a <a href="{{ route('docs', 'banner') }}">banner</a>.</p>
    <p>Put <code>&lt;x-ui.toaster /&gt;</code> once in the layout. Write messages in the past tense, without an ending period.</p>

    <h2>From the server</h2>
    <p>Flash it before redirecting, and it shows on the next page:</p>
    <x-docs.code lang="php">
        return back()->with('toast', 'Settings saved');

        return back()->with('toast', [
            'message' => 'Booking cancelled',
            'variant' => 'danger',
            'action' => ['label' => 'Undo', 'href' => route('bookings.restore', $booking)],
        ]);
    </x-docs.code>

    <h2>From JavaScript</h2>
    <x-docs.code lang="js">
        toast('Link copied');
        toast({ message: 'Appointment cancelled', action: { label: 'Undo', onClick: restore } });
        toast({ message: 'Couldn’t save', variant: 'danger', duration: 8000 });
    </x-docs.code>
    <ul>
        <li><code>variant</code>: success (the default), info, attention or danger.</li>
        <li><code>duration</code> in milliseconds: 5 seconds by default, 10 for danger; <code>0</code> stays until closed.</li>
        <li><code>action</code>: <code>{ label, href }</code> for a link or <code>{ label, onClick }</code> for a button, like Undo.</li>
    </ul>

    <h2>Behavior</h2>
    <ul>
        <li>A line at the bottom drains to show the time left; hovering or focusing the toast pauses it.</li>
        <li>At most three show at once; the oldest leaves first.</li>
        <li>Toasts show above dialogs and drawers, and stay usable while one is open.</li>
    </ul>

    <h2>Accessibility</h2>
    <ul>
        <li>The toaster is a polite live region: messages are announced after whatever the screen reader is saying, never interrupting it.</li>
        <li>Escape closes the focused toast, and only the toast.</li>
        <li>Don't put the only way to do something in a toast: it goes away. Undo is fine because it's also a shortcut.</li>
    </ul>
</x-docs.layout>
