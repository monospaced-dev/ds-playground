<div class="docs-grid" style="width: 100%; margin: 0">
    <x-ui.card title="Today" description="Sat, Dec 19" heading="h2">
        <p style="margin: 0; font-size: var(--text-titleLarge-size); font-weight: 600">14 booked</p>
        <x-slot:footer><x-ui.button size="small" variant="ghost" href="#schedule">Open schedule</x-ui.button></x-slot:footer>
    </x-ui.card>
    <x-ui.card title="Maria Lopez" description="Balayage · 2:00 PM" href="#maria" status="confirmed" heading="h2">
        <x-ui.status is="confirmed" />
    </x-ui.card>
    <x-ui.card variant="muted" heading="h2" title="Tip" description="Clients who get a reminder text miss half as many appointments." />
</div>
