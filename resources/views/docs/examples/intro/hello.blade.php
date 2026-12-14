<div class="docs-stack">
    <x-ui.form-control label="Your name" name="name">
        <x-ui.text-input placeholder="Maria Lopez" />
    </x-ui.form-control>
    <x-ui.form-control label="Visit" name="visit">
        <x-ui.date-picker time :min="today()" />
    </x-ui.form-control>
    <x-ui.button variant="primary" block>Book</x-ui.button>
</div>
