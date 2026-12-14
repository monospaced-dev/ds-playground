<x-ui.icon-button aria-label="Appointment actions" popovertarget="demo-appt-menu"><x-icon.dots /></x-ui.icon-button>

<x-ui.menu id="demo-appt-menu" label="Appointment actions">
    <x-ui.menu-heading>Maria Lopez · 2:00 PM</x-ui.menu-heading>
    <x-ui.menu-item onclick="toast('Checked in')">
        <x-slot:icon><x-icon.check-circle /></x-slot:icon>
        Check in
    </x-ui.menu-item>
    <x-ui.menu-item onclick="toast('Opening the calendar')" hint="R">
        <x-slot:icon><x-icon.calendar /></x-slot:icon>
        Reschedule
    </x-ui.menu-item>
    <x-ui.menu-item disabled>
        <x-slot:icon><x-icon.mail /></x-slot:icon>
        Send receipt
    </x-ui.menu-item>
    <x-ui.menu-divider />
    <x-ui.menu-item danger onclick="toast({ message: 'Cancelled', variant: 'danger' })">
        <x-slot:icon><x-icon.trash /></x-slot:icon>
        Cancel appointment
    </x-ui.menu-item>
</x-ui.menu>
