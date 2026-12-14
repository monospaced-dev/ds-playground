<x-ui.calendar name="vacation" mode="range" :value="[
    'start' => today()->addDays(5)->toDateString(),
    'end' => today()->addDays(9)->toDateString(),
]" label="Vacation" />
