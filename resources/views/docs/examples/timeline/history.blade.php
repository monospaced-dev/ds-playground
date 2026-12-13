<div style="width: 100%; max-width: 520px">
    <x-ui.timeline>
        <x-ui.timeline-day label="Mon, Dec 14" />
        <x-ui.timeline-item title="Booked online" time="3:12 PM" datetime="2026-12-14T15:12" />
        <x-ui.timeline-item tone="attention" icon="clock" title="Deposit requested" time="3:12 PM" datetime="2026-12-14T15:12" />
        <x-ui.timeline-day label="Today" />
        <x-ui.timeline-item tone="success" icon="check" time="9:24 AM" datetime="2026-12-19T09:24">
            <x-slot:title><strong>Ana Reyes</strong> checked Maria in</x-slot:title>
        </x-ui.timeline-item>
        <x-ui.timeline-item avatar="Leo Park" title="Leo Park left a note" time="9:40 AM" datetime="2026-12-19T09:40">
            Running 10 minutes behind, started the toner early.
        </x-ui.timeline-item>
    </x-ui.timeline>
</div>
