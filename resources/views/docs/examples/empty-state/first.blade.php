<x-ui.card style="width: 100%; max-width: 520px">
    <x-ui.empty-state icon="users" title="No clients yet" heading="h2"
        description="Clients appear here after their first booking, or add one now.">
        <x-slot:actions>
            <x-ui.button variant="primary">
                <x-slot:leading><x-icon.plus /></x-slot:leading>
                Add client
            </x-ui.button>
        </x-slot:actions>
    </x-ui.empty-state>
</x-ui.card>
