<div class="docs-stack">
    <x-ui.form-control label="Service" name="cb_service">
        <x-ui.combobox placeholder="Search services" :options="[
            ['value' => 'cut', 'label' => 'Haircut', 'description' => '45 min · from $40', 'group' => 'Cuts'],
            ['value' => 'kids', 'label' => 'Kids cut', 'description' => '30 min · $25', 'group' => 'Cuts'],
            ['value' => 'color', 'label' => 'Single process color', 'description' => '90 min · from $85', 'group' => 'Color'],
            ['value' => 'balayage', 'label' => 'Balayage', 'description' => '3 hr · from $210', 'group' => 'Color'],
            ['value' => 'gloss', 'label' => 'Gloss', 'description' => '30 min · $45', 'group' => 'Color', 'disabled' => true],
        ]" />
    </x-ui.form-control>
</div>
