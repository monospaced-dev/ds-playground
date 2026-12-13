<x-ui.stepper label="Setup" current="hours" orientation="vertical" :steps="[
    'salon' => ['label' => 'Your salon', 'description' => 'Downtown Studio'],
    'hours' => ['label' => 'Opening hours', 'description' => 'When people can book'],
    'services' => 'Services and prices',
    'staff' => 'Invite your team',
]" />
