<div class="docs-stack">
    <x-ui.form-control label="Client" name="cb_client" hint="Try “mar” or a phone number.">
        <x-ui.combobox :source="route('combobox.clients')" placeholder="Search clients"
            create="Add “:query” as a new client">
            <x-slot:leading><x-icon.user /></x-slot:leading>
        </x-ui.combobox>
    </x-ui.form-control>
</div>
