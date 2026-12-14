<div class="block-page">
    <header class="block-header">
        <div>
            <h2 class="block-title">Good morning, Ana</h2>
            <p class="block-muted">Here's Downtown Studio this week.</p>
        </div>
    </header>

    <div class="block-stats">
        @foreach ([['Booked today', '14', '+3 vs last Sat'], ['Takings this week', '$4,180', 'Up 8%'], ['No-shows this month', '2', 'Down from 5'], ['Waitlist', '6', 'For this weekend']] as [$label, $value, $note])
            <x-ui.card padding="small">
                <p class="block-stat__label">{{ $label }}</p>
                <p class="block-stat__value">{{ $value }}</p>
                <p class="block-muted">{{ $note }}</p>
            </x-ui.card>
        @endforeach
    </div>

    <div class="block-split">
        <x-ui.card title="Next up" heading="h3" padding="none">
            <x-slot:actions><x-ui.button size="small" variant="ghost" href="#schedule">Schedule</x-ui.button></x-slot:actions>
            <x-ui.table label="Next appointments" density="compact">
                <thead><tr><th>Time</th><th>Client</th><th>Status</th></tr></thead>
                <tbody>
                    <tr><td class="tabular-nums">10:30 AM</td><td>Jo Patel</td><td><x-ui.status is="confirmed" /></td></tr>
                    <tr><td class="tabular-nums">11:15 AM</td><td>Sam Kim</td><td><x-ui.status is="deposit_due" /></td></tr>
                    <tr><td class="tabular-nums">1:00 PM</td><td>Rosa Diaz</td><td><x-ui.status is="pending" /></td></tr>
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Activity" heading="h3">
            <x-ui.timeline density="compact" order="newest">
                <x-ui.timeline-item tone="success" icon="check" title="Maria Lopez checked in" time="9:24 AM" />
                <x-ui.timeline-item avatar="Leo Park" title="Leo is running late" time="9:10 AM" />
                <x-ui.timeline-item title="Rosa Diaz booked online" time="8:02 AM" />
            </x-ui.timeline>
        </x-ui.card>
    </div>
</div>
