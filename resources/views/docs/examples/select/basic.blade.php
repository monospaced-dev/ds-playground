<div class="docs-stack">
    <x-ui.form-control label="Service" name="service_select">
        <x-ui.select placeholder="Choose a service" :options="[
            'cut' => 'Haircut',
            'color' => 'Color',
            'blowout' => 'Blowout',
            'treatment' => 'Treatment',
        ]" />
    </x-ui.form-control>
</div>
