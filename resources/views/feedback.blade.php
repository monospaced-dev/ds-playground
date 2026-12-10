<x-layout title="Feedback">
    <h1 class="page-title">Feedback</h1>
    <p class="page-lead">A banner belongs to the page and stays while it's true. A toast confirms something that just happened, then gets out of the way. Empty states and skeletons cover the moments before there's content: nothing yet, nothing found, failed, or on its way.</p>

    <div class="stack">
        <section class="card card--padded">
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
                <div class="muted" style="padding: var(--space-5)">Card content continues here.</div>
            </div>
        </section>

        <section class="card card--padded">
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
            <pre class="code" data-scroll-region data-scroll-label="Flash a toast from a redirect" style="border-radius: var(--radius-large); margin-top: var(--space-4); border: 0">return back()->with('toast', 'Settings saved');

return back()->with('toast', [
    'message' => 'Booking cancelled',
    'variant' => 'danger',
    'action' => ['label' => 'Undo', 'href' => route('bookings.restore', $booking)],
]);</pre>
        </section>

        <section class="card card--padded" aria-labelledby="empty-title">
            <h2 class="section-title" id="empty-title">Empty state</h2>
            <div class="fb-empty-grid">
                <div class="fb-frame">
                    <p class="fb-frame__label">First use</p>
                    <x-ui.empty-state icon="calendar" title="No appointments yet"
                        description="Book your first client, or share your booking link so clients can book themselves.">
                        <x-slot:actions>
                            <x-ui.button variant="primary" size="small">
                                <x-slot:leading><x-icon.plus /></x-slot:leading>
                                New appointment
                            </x-ui.button>
                            <x-ui.button size="small" onclick="toast('Booking link copied')">Copy booking link</x-ui.button>
                        </x-slot:actions>
                    </x-ui.empty-state>
                </div>
                <div class="fb-frame">
                    <p class="fb-frame__label">Nothing found</p>
                    <x-ui.empty-state icon="search" title="No clients match “Rosa”" description="Check the spelling, or search by phone number.">
                        <x-slot:actions>
                            <x-ui.button size="small" variant="ghost">Clear search</x-ui.button>
                        </x-slot:actions>
                    </x-ui.empty-state>
                </div>
                <div class="fb-frame">
                    <p class="fb-frame__label">Failed</p>
                    <x-ui.empty-state icon="alert-triangle" tone="danger" title="Couldn’t load the schedule"
                        description="The booking engine didn’t answer. Your appointments are safe.">
                        <x-slot:actions>
                            <x-ui.button size="small" onclick="toast({ message: 'Trying again…', variant: 'info' })">Try again</x-ui.button>
                        </x-slot:actions>
                    </x-ui.empty-state>
                </div>
                <div class="fb-frame">
                    <p class="fb-frame__label">All done</p>
                    <x-ui.empty-state icon="check-circle" tone="success" title="You’re all caught up" description="No one is waiting to be checked in." />
                </div>
            </div>
            <p class="muted" style="margin: var(--space-4) 0 0; font-size: var(--text-small-size)">There’s a small one inside the Data table: filter it to No-show. The drawer’s “Load one that fails” on Overlays uses the failed kind.</p>
        </section>

        <section class="card card--padded" aria-labelledby="loading-title">
            <h2 class="section-title" id="loading-title">Loading</h2>
            <div class="fb-loading-head">
                <p class="muted" style="margin: 0">Skeletons wait 150ms before showing, so a quick load never flashes them.</p>
                <div class="row">
                    <x-ui.button size="small" data-load="1600">Slow load</x-ui.button>
                    <x-ui.button size="small" data-load="100">Fast load</x-ui.button>
                </div>
            </div>

            <div class="fb-list" data-load-target>
                <div data-load-content>
                    @foreach (array_slice(\App\Support\DemoDay::all(), 2, 4) as $a)
                        <div class="fb-list__row">
                            <x-ui.avatar :name="$a['client']" decorative />
                            <div class="fb-list__text">
                                <strong>{{ $a['client'] }}</strong>
                                <span class="muted">{{ $a['service'] }} with {{ $a['stylistName'] }} · {{ $a['time'] }}</span>
                            </div>
                            <x-ui.status :is="$a['status']" />
                        </div>
                    @endforeach
                </div>
                <x-ui.loading label="Loading appointments" data-load-placeholder hidden>
                    @foreach (range(1, 4) as $i)
                        <div class="fb-list__row">
                            <x-ui.skeleton shape="circle" />
                            <div class="fb-list__text" style="gap: 8px">
                                <x-ui.skeleton :width="['45%', '35%', '50%', '40%'][$i - 1]" />
                                <x-ui.skeleton width="70%" height="10px" />
                            </div>
                            <x-ui.skeleton width="76px" height="20px" style="border-radius: 999px" />
                        </div>
                    @endforeach
                </x-ui.loading>
            </div>

            <p class="eyebrow" style="margin-top: var(--space-5)">The pieces</p>
            <div class="fb-shapes">
                <div><span class="fb-shape-label">line, lines</span><x-ui.skeleton /><x-ui.skeleton :lines="3" style="margin-top: 10px" /></div>
                <div><span class="fb-shape-label">title</span><x-ui.skeleton shape="title" width="70%" /></div>
                <div><span class="fb-shape-label">circle</span><x-ui.skeleton shape="circle" size="40px" /></div>
                <div><span class="fb-shape-label">rect</span><x-ui.skeleton shape="rect" height="64px" /></div>
                <div><span class="fb-shape-label">button</span><x-ui.skeleton shape="button" /></div>
            </div>
        </section>
    </div>

    <script>
        // Swap the list for skeletons, then back, the way a real fetch would
        document.addEventListener("click", (event) => {
            const button = event.target.closest("[data-load]");
            if (!button) return;
            const box = document.querySelector("[data-load-target]");
            const content = box.querySelector("[data-load-content]");
            const placeholder = box.querySelector("[data-load-placeholder]");
            content.hidden = true;
            placeholder.hidden = false;
            setTimeout(() => { placeholder.hidden = true; content.hidden = false; }, Number(button.dataset.load));
        });
    </script>
</x-layout>
