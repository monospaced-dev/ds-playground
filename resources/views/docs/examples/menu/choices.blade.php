<x-ui.button popovertarget="demo-sort-menu">
    Sort by: Next visit
    <x-slot:trailing><x-icon.chevron-down /></x-slot:trailing>
</x-ui.button>

<x-ui.menu id="demo-sort-menu" label="Sort clients by">
    <x-ui.menu-item :checked="true">Next visit</x-ui.menu-item>
    <x-ui.menu-item :checked="false">Last visit</x-ui.menu-item>
    <x-ui.menu-item :checked="false">Name</x-ui.menu-item>
</x-ui.menu>
