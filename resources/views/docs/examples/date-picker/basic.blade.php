<div class="docs-stack">
    <x-ui.form-control label="Date" name="date" hint="Closed on Sundays.">
        <x-ui.date-picker :min="today()" :disabled-weekdays="[0]" />
    </x-ui.form-control>
</div>
