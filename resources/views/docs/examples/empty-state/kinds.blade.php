<div class="docs-grid" style="width: 100%; margin: 0">
    <x-ui.card>
        <x-ui.empty-state size="small" icon="search" title="No clients match “Rosa”"
            description="Check the spelling, or search by phone number.">
            <x-slot:actions><x-ui.button size="small" variant="ghost">Clear search</x-ui.button></x-slot:actions>
        </x-ui.empty-state>
    </x-ui.card>
    <x-ui.card>
        <x-ui.empty-state size="small" tone="success" icon="check-circle" title="All caught up"
            description="Every time-off request has an answer." />
    </x-ui.card>
    <x-ui.card>
        <x-ui.empty-state size="small" tone="danger" icon="alert-triangle" title="Couldn’t load the schedule"
            description="Something went wrong on our side.">
            <x-slot:actions><x-ui.button size="small">Try again</x-ui.button></x-slot:actions>
        </x-ui.empty-state>
    </x-ui.card>
</div>
