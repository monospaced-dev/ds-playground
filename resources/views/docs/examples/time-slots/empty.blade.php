<div style="width: 100%; max-width: 460px">
    <x-ui.time-slots label="Time" name="slot_none" :slots="[]">
        <x-slot:none>
            <x-ui.empty-state size="small" icon="calendar-off" title="Fully booked this day"
                description="Join the waitlist and we'll text you if a time opens up.">
                <x-slot:actions><x-ui.button size="small">Join the waitlist</x-ui.button></x-slot:actions>
            </x-ui.empty-state>
        </x-slot:none>
    </x-ui.time-slots>
</div>
