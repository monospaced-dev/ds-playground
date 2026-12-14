<div class="docs-stack">
    <x-ui.text-input type="search" aria-label="Search clients" placeholder="Search clients">
        <x-slot:leading><x-icon.search /></x-slot:leading>
    </x-ui.text-input>
    <x-ui.form-control label="Tip" name="ti_tip">
        <x-ui.text-input type="number" inputmode="decimal" placeholder="0.00">
            <x-slot:leading>$</x-slot:leading>
            <x-slot:trailing>USD</x-slot:trailing>
        </x-ui.text-input>
    </x-ui.form-control>
</div>
