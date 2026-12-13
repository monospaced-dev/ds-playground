<div class="block-page">
    <header class="block-header">
        <div>
            <h2 class="block-title">Saturday, Dec 19</h2>
            <p class="block-muted">14 booked · 2 on the waitlist</p>
        </div>
        <div class="block-actions">
            <x-ui.segmented-control label="Show" name="staff_view" value="day" size="small" :options="[
                'day' => ['label' => 'Day', 'icon' => 'list'],
                'week' => ['label' => 'Week', 'icon' => 'columns'],
            ]" />
            <x-ui.button variant="primary" size="small">
                <x-slot:leading><x-icon.plus /></x-slot:leading>
                New appointment
            </x-ui.button>
        </div>
    </header>

    <x-ui.banner variant="attention" title="Leo is running 15 minutes late">
        His 10:30 client has been texted.
    </x-ui.banner>

    <x-ui.schedule from="09:00" to="14:00" now="10:40" slots label="Saturday schedule" :columns="[
        'ana' => ['label' => 'Ana Reyes', 'meta' => '3 booked', 'avatar' => 'Ana Reyes'],
        'leo' => ['label' => 'Leo Park', 'meta' => '2 booked', 'avatar' => 'Leo Park'],
    ]" :closed="['leo' => [['12:00', '12:30']]]">
        <x-ui.schedule-event column="ana" start="09:30" end="12:30" tone="primary" title="Maria Lopez" meta="Balayage"
            command="show-modal" commandfor="block-appt" />
        <x-ui.schedule-event column="ana" start="13:00" end="13:45" title="Rosa Diaz" meta="Haircut"
            command="show-modal" commandfor="block-appt" />
        <x-ui.schedule-event column="leo" start="09:00" end="09:45" tone="success" title="Sam Kim" meta="Fade" muted />
        <x-ui.schedule-event column="leo" start="10:45" end="11:30" tone="attention" title="Jo Patel" meta="Kids cut · running late"
            command="show-modal" commandfor="block-appt" />
    </x-ui.schedule>

    <x-ui.drawer id="block-appt" title="Maria Lopez" description="Balayage · 9:30 AM – 12:30 PM">
        <x-slot:meta><x-ui.status is="checked_in" /></x-slot:meta>
        <x-ui.description-list size="small">
            <x-ui.description-item label="Stylist">Ana Reyes</x-ui.description-item>
            <x-ui.description-item label="Phone" copy="(210) 555-0142">(210) 555-0142</x-ui.description-item>
            <x-ui.description-item label="Notes">Patch test before color.</x-ui.description-item>
        </x-ui.description-list>
        <x-slot:footer>
            <x-ui.button data-drawer-close>Close</x-ui.button>
            <x-ui.button variant="primary" data-drawer-close onclick="toast('Checked out')">Check out</x-ui.button>
        </x-slot:footer>
    </x-ui.drawer>
</div>
