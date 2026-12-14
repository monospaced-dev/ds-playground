<x-ui.calendar name="visit_day" :min="today()" :disabled-weekdays="[0]" :marks="[
    today()->addDays(2)->toDateString() => ['tone' => 'attention', 'label' => 'A few times left'],
    today()->addDays(3)->toDateString() => ['tone' => 'success', 'label' => 'Lots of openings'],
]" />
