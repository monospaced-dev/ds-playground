<div class="block-page">
    <x-ui.stepper label="Booking progress" current="time" :steps="[
        'service' => ['label' => 'Service', 'description' => 'Balayage'],
        'stylist' => ['label' => 'Stylist', 'description' => 'Ana Reyes'],
        'time' => 'Time',
        'confirm' => 'Confirm',
    ]" />

    <div class="block-split">
        <section aria-labelledby="pick-time" class="block-stack">
            <h2 class="block-title" id="pick-time">Pick a time</h2>
            <div class="block-booking">
                <x-ui.calendar name="booking_day" :min="today()" :disabled-weekdays="[0, 1]" :value="today()->addDays(3)->toDateString()" label="Day" />
                <x-ui.time-slots label="Times" name="booking_time" :duration="180" from="09:00" to="15:00" every="30"
                    :booked="['09:00', '09:30', '13:00']" :limited="['12:00' => 1]" value="10:30" />
            </div>
        </section>

        <aside aria-label="Summary">
            <x-ui.card title="Your appointment" heading="h2" variant="muted">
                <x-ui.description-list size="small">
                    <x-ui.description-item label="Service">Balayage · 3 hr</x-ui.description-item>
                    <x-ui.description-item label="Stylist">
                        <span class="docs-row" style="gap: var(--space-2)"><x-ui.avatar name="Ana Reyes" size="xsmall" decorative /> Ana Reyes</span>
                    </x-ui.description-item>
                    <x-ui.description-item label="When">{{ today()->addDays(3)->format('D, M j') }}, 10:30 AM</x-ui.description-item>
                    <x-ui.description-item label="Price">From $210</x-ui.description-item>
                </x-ui.description-list>
                <x-slot:footer>
                    <x-ui.button variant="ghost">Back</x-ui.button>
                    <x-ui.button variant="primary">
                        Continue
                        <x-slot:trailing><x-icon.arrow-right /></x-slot:trailing>
                    </x-ui.button>
                </x-slot:footer>
            </x-ui.card>
        </aside>
    </div>
</div>
