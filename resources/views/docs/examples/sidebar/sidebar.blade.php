<div class="docs-sidebar-demo">
    <x-ui.sidebar id="demo-sidebar" label="Staff" :collapsible="false">
        <x-slot:header>
            <a href="#" class="docs-brand"><span class="docs-brand__mark" aria-hidden="true"></span><span class="sidebar__label">Downtown Studio</span></a>
        </x-slot:header>

        <x-ui.sidebar-section title="Today">
            <x-ui.sidebar-item href="#schedule" icon="calendar" current>Schedule</x-ui.sidebar-item>
            <x-ui.sidebar-item href="#waitlist" icon="list" :count="3" count-label="waiting">Waitlist</x-ui.sidebar-item>
            <x-ui.sidebar-item href="#messages" icon="message">Messages</x-ui.sidebar-item>
        </x-ui.sidebar-section>
        <x-ui.sidebar-section title="Business">
            <x-ui.sidebar-item href="#clients" icon="users">Clients</x-ui.sidebar-item>
            <x-ui.sidebar-item href="#reports" icon="chart">Reports</x-ui.sidebar-item>
        </x-ui.sidebar-section>

        <x-slot:footer>
            <x-ui.sidebar-account name="Ana Reyes" description="Owner" menu-id="demo-account-menu">
                <x-ui.menu-item href="#profile">
                    <x-slot:icon><x-icon.user /></x-slot:icon>
                    Profile
                </x-ui.menu-item>
                <x-ui.menu-divider />
                <x-ui.menu-item>
                    <x-slot:icon><x-icon.log-out /></x-slot:icon>
                    Sign out
                </x-ui.menu-item>
            </x-ui.sidebar-account>
        </x-slot:footer>
    </x-ui.sidebar>
</div>
