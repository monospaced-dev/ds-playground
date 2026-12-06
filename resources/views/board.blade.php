@php
    use App\Support\DemoBoard;
    use App\Support\DemoDay;
@endphp

<x-layout title="Board">
    <h1 class="page-title">Board and timeline</h1>
    <p class="page-lead">Today’s appointments by stage. Drag a card to move it, or focus one and press Space, then the arrow keys. Each move is saved and lands in the activity below.</p>

    <div class="bd-toolbar">
        <x-ui.toggle name="fail_next" label="Make the next save fail" data-fail-next />
        <span class="muted bd-hint">To see a move undo itself when the server says no.</span>
    </div>

    <x-ui.kanban label="Today’s appointments" heading="h2" style="--kanban-column-min: 196px" data-board>
        @foreach (DemoBoard::COLUMNS as $key => $col)
            <x-ui.kanban-column :key="$key" :title="$col['title']" :tone="$col['tone']" :limit="$col['limit'] ?? null"
                :empty="$key === 'chair' ? 'No one in a chair' : 'Nothing here'">
                @foreach (DemoBoard::cards($key) as $a)
                    <x-ui.kanban-card :id="$a['id']" :name="$a['client']" :status="$a['status']">
                        <p class="kanban-card__title">
                            <button type="button" class="cell-link" command="show-modal" commandfor="appointment"
                                data-drawer-src="{{ route('appointments.show', $a['id']) }}" data-drawer-title="{{ $a['client'] }}">{{ $a['client'] }}</button>
                        </p>
                        <p class="kanban-card__meta">{{ $a['service'] }} · {{ $a['time'] }}</p>
                        <div class="kanban-card__footer">
                            <span class="bd-who"><x-ui.avatar :name="$a['stylistName']" size="xsmall" decorative />{{ \Illuminate\Support\Str::before($a['stylistName'], ' ') }}</span>
                            <span data-card-status><x-ui.status :is="$a['status']" /></span>
                        </div>
                    </x-ui.kanban-card>
                @endforeach
                @if ($key === 'waiting')
                    <x-slot:footer>
                        <x-ui.button variant="ghost" size="small" block command="show-modal" commandfor="walk-in-board">
                            <x-slot:leading><x-icon.plus /></x-slot:leading>
                            Add a walk-in
                        </x-ui.button>
                    </x-slot:footer>
                @endif
            </x-ui.kanban-column>
        @endforeach
    </x-ui.kanban>

    <div class="bd-below">
        <section class="card card--padded" aria-labelledby="activity-title">
            <h2 class="section-title" id="activity-title">Activity</h2>
            <x-ui.timeline order="newest" data-activity>
                <x-ui.timeline-day label="Today" />
                <x-ui.timeline-item tone="primary" icon="clock" title="Maria Lopez’s color started" time="9:31 AM" datetime="2026-12-12T09:31" />
                <x-ui.timeline-item avatar="Leo Park" time="9:40 AM" datetime="2026-12-12T09:40">
                    <x-slot:title><strong>Leo Park</strong> left a note on Grace Liu</x-slot:title>
                    Likes it a little shorter at the back. Booked her again for January.
                </x-ui.timeline-item>
                <x-ui.timeline-item tone="danger" icon="x" title="Omar Haddad marked as no-show" time="9:20 AM" datetime="2026-12-12T09:20" />
                <x-ui.timeline-item tone="success" icon="check" time="9:02 AM" datetime="2026-12-12T09:02">
                    <x-slot:title><strong>Grace Liu</strong> paid $35.00</x-slot:title>
                </x-ui.timeline-item>
                <x-ui.timeline-day label="Yesterday" />
                <x-ui.timeline-item title="Hannah Wells cancelled her consultation" time="6:05 PM" datetime="2026-12-11T18:05" />
                <x-ui.timeline-item tone="attention" icon="bell" title="Deposit reminder sent to Priya Shah" time="9:00 AM" datetime="2026-12-11T09:00" />
            </x-ui.timeline>
        </section>

        <section class="card card--padded" aria-labelledby="keys-title">
            <h2 class="section-title" id="keys-title">Moving cards</h2>
            <dl class="bd-keys">
                <dt>Drag</dt><dd>Mouse, pen or finger. Near the board’s edge, it scrolls.</dd>
                <dt><kbd>Space</kbd></dt><dd>Pick up the focused card, and drop it again</dd>
                <dt><kbd>←</kbd> <kbd>→</kbd></dt><dd>Move it to the next stage</dd>
                <dt><kbd>↑</kbd> <kbd>↓</kbd></dt><dd>Move it up or down in its stage</dd>
                <dt><kbd>Esc</kbd></dt><dd>Put it back where it was</dd>
            </dl>
            <p class="muted" style="margin: var(--space-4) 0 0; font-size: var(--text-small-size)">“In the chair” has a limit of 3 (one per stylist); a fourth card turns its count amber. A click on the client’s name opens the appointment; a click and drag moves the card.</p>
        </section>
    </div>

    <x-ui.drawer id="appointment" title="Appointment" />

    <x-ui.dialog id="walk-in-board" title="Add a walk-in" description="They’ll go to the top of Waiting." size="small">
        <x-ui.form-control label="Name" name="board_walkin">
            <x-ui.text-input autocomplete="off" />
        </x-ui.form-control>
        <x-slot:footer>
            <x-ui.button command="close" commandfor="walk-in-board">Cancel</x-ui.button>
            <x-ui.button variant="primary" command="close" commandfor="walk-in-board" onclick="toast('Walk-in added')">Add</x-ui.button>
        </x-slot:footer>
    </x-ui.dialog>

    <script>
        document.addEventListener("kanban:move", async (event) => {
            const { id, to, card, revert } = event.detail;
            const failToggle = document.querySelector("[data-fail-next] input, input[name=fail_next]");
            const fail = failToggle?.checked;
            if (failToggle) failToggle.checked = false;
            try {
                const res = await fetch("{{ route('board.move') }}", {
                    method: "POST",
                    headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ id, to, fail }),
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || "Couldn’t save that move.");
                // The server sends back the new badge and the activity line, already rendered
                card.querySelector("[data-card-status]").innerHTML = data.badge;
                // Keep the card's status attributes in step, for the edge color and "ended"
                card.dataset.status = data.status;
                card.dataset.statusTone = data.tone;
                card.toggleAttribute("data-status-ended", !!data.ended);
                const activity = document.querySelector("[data-activity]");
                activity.querySelector(".timeline-day").insertAdjacentHTML("afterend", data.activity);
                toast({ message: data.message, variant: "success" });
            } catch (err) {
                revert();
                toast({ message: err.message, variant: "danger" });
            }
        });
    </script>
</x-layout>
