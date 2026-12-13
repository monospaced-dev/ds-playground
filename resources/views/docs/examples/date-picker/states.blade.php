<div class="docs-stack">
    <x-ui.form-control label="Date" name="date_error" error="Pick a day the salon is open.">
        <x-ui.date-picker />
    </x-ui.form-control>
    <x-ui.form-control label="Date" name="date_disabled" disabled>
        <x-ui.date-picker :value="today()->addDays(3)->toDateString()" />
    </x-ui.form-control>
</div>
