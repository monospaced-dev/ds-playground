<form class="docs-stack" onsubmit="event.preventDefault(); toast('Booked for Tuesday at 2:00 PM')">
    <x-ui.form-control label="Email" name="email" hint="The confirmation goes here.">
        <x-ui.text-input type="email" placeholder="maria@example.com" />
    </x-ui.form-control>
    <x-ui.button variant="primary" type="submit">Confirm booking</x-ui.button>
</form>
