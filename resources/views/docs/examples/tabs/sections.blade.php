<div style="width: 100%">
    <x-ui.tabs label="Client" selected="visits" :tabs="[
        'visits' => ['label' => 'Visits', 'count' => 12],
        'notes' => 'Notes',
        'billing' => ['label' => 'Billing', 'disabled' => true],
    ]">
        <x-slot:visits>
            <p style="margin: 0">Last visit: Balayage with Ana, Nov 28. Next: Dec 19 at 10:00 AM.</p>
        </x-slot:visits>
        <x-slot:notes>
            <p style="margin: 0">Prefers quiet appointments. Sensitive scalp: patch test before color.</p>
        </x-slot:notes>
    </x-ui.tabs>
</div>
