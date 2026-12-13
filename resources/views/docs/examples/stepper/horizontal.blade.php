<div style="width: 100%">
    <x-ui.stepper label="Booking progress" current="time" :steps="[
        'service' => ['label' => 'Service', 'description' => 'Balayage', 'href' => '#service'],
        'stylist' => ['label' => 'Stylist', 'description' => 'Ana Reyes', 'href' => '#stylist'],
        'time' => 'Time',
        'confirm' => 'Confirm',
    ]" />
</div>
