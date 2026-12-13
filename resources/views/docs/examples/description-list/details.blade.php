<x-ui.card style="width: 100%; max-width: 520px" title="Appointment" heading="h2">
    <x-ui.description-list dividers>
        <x-ui.description-item label="Client">
            <span class="docs-row" style="gap: var(--space-2)"><x-ui.avatar name="Maria Lopez" size="small" decorative /> Maria Lopez</span>
        </x-ui.description-item>
        <x-ui.description-item label="When">Sat, Dec 19, 2:00 – 5:00 PM</x-ui.description-item>
        <x-ui.description-item label="Phone" copy="(210) 555-0142">(210) 555-0142</x-ui.description-item>
        <x-ui.description-item label="Status"><x-ui.status is="deposit_due" /></x-ui.description-item>
        <x-ui.description-item label="Notes" />
    </x-ui.description-list>
</x-ui.card>
