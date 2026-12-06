<x-layout title="Feedback">
    <h1 class="page-title">Banner and toast</h1>
    <p class="page-lead">A banner belongs to the page and stays while it's true. A toast confirms something that just happened, then gets out of the way. If the person has to act on it, it's a banner.</p>

    <div class="stack">
        <section class="card card-pad">
            <h2 class="section-title">Banner</h2>
            <div class="stack" style="gap: var(--space-3); max-width: 640px">
                <x-ui.banner>
                    A $20 deposit holds your spot. It comes off the final price.
                </x-ui.banner>

                <x-ui.banner variant="success" title="You're booked" dismissible>
                    Color with Ana Reyes on Thursday, Dec 10 at 2:30 PM. We sent the details to maria@example.com.
                </x-ui.banner>

                <x-ui.banner variant="attention" title="Deposit due Thursday">
                    Pay the deposit to keep this booking. Unpaid bookings are released 24 hours before the appointment.
                    <x-slot:actions>
                        <x-ui.button size="small" variant="primary">Pay $20 deposit</x-ui.button>
                        <x-ui.button size="small" variant="ghost">Remind me later</x-ui.button>
                    </x-slot:actions>
                </x-ui.banner>

                <x-ui.banner variant="danger" title="Calendar sync stopped">
                    New bookings won't show up in Google Calendar until you reconnect.
                    <x-slot:actions>
                        <x-ui.button size="small">Reconnect calendar</x-ui.button>
                    </x-slot:actions>
                </x-ui.banner>

                <x-ui.banner dismiss-key="feedback-demo-remembered" dismissible>
                    Dismiss this one and reload: it stays gone, remembered in this browser.
                </x-ui.banner>
            </div>

            <h3 class="eyebrow" style="margin-top: var(--space-6)">Full width, at the top of a card</h3>
            <div class="card" style="max-width: 640px; overflow: hidden; box-shadow: var(--shadow-sm)">
                <x-ui.banner variant="attention" full>
                    You're viewing last week's schedule.
                </x-ui.banner>
                <div class="card-pad muted">Card content continues here.</div>
            </div>
        </section>

        <section class="card card-pad">
            <h2 class="section-title">Toast</h2>
            <p class="muted" style="margin-top: calc(-1 * var(--space-2))">Bottom right, newest at the bottom, three at most. Hover one to pause its timer. Escape closes the focused toast.</p>

            <p class="eyebrow" style="margin-top: var(--space-4)">From JavaScript</p>
            <div class="row">
                <x-ui.button onclick="toast('Link copied')">Success</x-ui.button>
                <x-ui.button onclick="toast({ message: 'Your schedule syncs every 15 minutes', variant: 'info' })">Info</x-ui.button>
                <x-ui.button onclick="toast({ message: 'Two appointments overlap on Friday', variant: 'attention' })">Attention</x-ui.button>
                <x-ui.button onclick="toast({ message: 'Couldn’t reach the booking engine. Try again.', variant: 'danger' })">Danger</x-ui.button>
                <x-ui.button onclick="toast({ message: 'Appointment cancelled', action: { label: 'Undo', onClick: () => toast({ message: 'Appointment restored', variant: 'info' }) } })">With undo</x-ui.button>
            </div>

            <p class="eyebrow" style="margin-top: var(--space-5)">From the server, flashed after a redirect</p>
            <div class="row">
                @foreach (['success', 'info', 'attention', 'danger'] as $variant)
                    <form method="POST" action="{{ route('feedback.toast') }}">
                        @csrf
                        <input type="hidden" name="variant" value="{{ $variant }}">
                        <x-ui.button type="submit" variant="ghost">Flash {{ $variant }}</x-ui.button>
                    </form>
                @endforeach
            </div>
            <pre class="code" style="border-radius: var(--radius-large); margin-top: var(--space-4); border: 0">return back()->with('toast', 'Settings saved');

return back()->with('toast', [
    'message' => 'Booking cancelled',
    'variant' => 'danger',
    'action' => ['label' => 'Undo', 'href' => route('bookings.restore', $booking)],
]);</pre>
        </section>
    </div>
</x-layout>
