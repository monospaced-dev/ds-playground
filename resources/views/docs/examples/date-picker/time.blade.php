<div class="docs-stack">
    <x-ui.form-control label="Consultation" name="starts_at">
        <x-ui.date-picker time :min="today()" min-time="09:00" max-time="17:00"
            :disabled-times="['11:00', '14:30']" />
    </x-ui.form-control>
</div>
