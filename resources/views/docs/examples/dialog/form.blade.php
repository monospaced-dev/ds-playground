<x-ui.button command="show-modal" commandfor="demo-new-client">
    <x-slot:leading><x-icon.plus /></x-slot:leading>
    New client
</x-ui.button>

<x-ui.dialog id="demo-new-client" title="New client">
    <form id="demo-new-client-form" class="docs-stack" style="max-width: none"
        onsubmit="event.preventDefault(); this.closest('dialog').close(); toast('Client added')">
        <x-ui.form-control label="Name" name="new_client_name">
            <x-ui.text-input autocomplete="off" />
        </x-ui.form-control>
        <x-ui.form-control label="Phone" name="new_client_phone" optional>
            <x-ui.text-input type="tel" />
        </x-ui.form-control>
    </form>
    <x-slot:footer>
        <x-ui.button command="close" commandfor="demo-new-client">Cancel</x-ui.button>
        <x-ui.button variant="primary" type="submit" form="demo-new-client-form">Add client</x-ui.button>
    </x-slot:footer>
</x-ui.dialog>
