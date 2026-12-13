<x-ui.button variant="danger" command="show-modal" commandfor="demo-cancel">Cancel booking</x-ui.button>

<x-ui.dialog id="demo-cancel" title="Cancel this appointment?" tone="danger"
    description="Ana will be notified and the time goes back on the schedule.">
    <p style="margin: 0">Maria Lopez · Balayage · Sat, Dec 19, 10:00 AM</p>
    <x-slot:footer>
        <x-ui.button command="close" commandfor="demo-cancel">Keep it</x-ui.button>
        <x-ui.button variant="danger" command="close" commandfor="demo-cancel" onclick="toast('Appointment cancelled')">Cancel appointment</x-ui.button>
    </x-slot:footer>
</x-ui.dialog>
