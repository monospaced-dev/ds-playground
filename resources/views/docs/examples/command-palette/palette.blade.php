<x-ui.button command="show-modal" commandfor="demo-palette">
    <x-slot:leading><x-icon.search /></x-slot:leading>
    Search the salon
</x-ui.button>

<x-ui.command-palette id="demo-palette" :hotkey="false" :recent="0" placeholder="Search clients, pages, actions…" :items="[
    ['group' => 'Pages', 'label' => 'Schedule', 'icon' => 'calendar', 'href' => '#schedule', 'keywords' => 'calendar today'],
    ['group' => 'Pages', 'label' => 'Clients', 'icon' => 'users', 'href' => '#clients'],
    ['group' => 'Clients', 'label' => 'Maria Lopez', 'avatar' => 'Maria Lopez', 'description' => '(210) 555-0142', 'href' => '#maria'],
    ['group' => 'Clients', 'label' => 'Rosa Diaz', 'avatar' => 'Rosa Diaz', 'description' => '(210) 555-0187', 'href' => '#rosa'],
    ['group' => 'Actions', 'label' => 'New appointment', 'icon' => 'plus', 'shortcut' => 'N', 'action' => 'new-appointment'],
    ['group' => 'Actions', 'label' => 'Block time off', 'icon' => 'calendar-off', 'action' => 'block-time'],
]" />
