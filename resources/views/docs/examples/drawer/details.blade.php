<x-ui.button command="show-modal" commandfor="demo-drawer">Maria Lopez, 2:00 PM</x-ui.button>

<x-ui.drawer id="demo-drawer" title="Maria Lopez" description="Balayage · Sat, Dec 19, 2:00 PM">
    <x-slot:meta><x-ui.status is="confirmed" /></x-slot:meta>
    <x-ui.description-list>
        <x-ui.description-item label="Stylist">Ana Reyes</x-ui.description-item>
        <x-ui.description-item label="Length">3 hours</x-ui.description-item>
        <x-ui.description-item label="Phone">(210) 555-0142</x-ui.description-item>
        <x-ui.description-item label="Notes">Patch test before color.</x-ui.description-item>
    </x-ui.description-list>
    <x-slot:footer>
        <x-ui.button data-drawer-close>Close</x-ui.button>
        <x-ui.button variant="primary" data-drawer-close onclick="toast('Checked in')">Check in</x-ui.button>
    </x-slot:footer>
</x-ui.drawer>
