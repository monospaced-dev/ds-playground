<x-docs.layout :page="$page">
    <x-docs.example file="sidebar.sidebar" heading="Sidebar" :padded="false" align="start" />

    <h2>Usage</h2>
    <p>The main navigation of an app with many pages: grouped links with icons and counts, the app's name at the top and the signed-in person at the bottom. This site uses it.</p>
    <p>Put it in the <code>sidebar</code> slot of <code>x-ui.app-shell</code>, the frame for the whole app. On wide screens the sidebar sits beside the page and can collapse to icons (remembered per browser). At 768px and below it becomes a top bar with a menu button that slides the sidebar in over the page.</p>
    <x-docs.code label="resources/views/components/layouts/staff.blade.php">
        @verbatim
        <x-ui.app-shell>
            <x-slot:sidebar>
                <x-ui.sidebar label="Staff">
                    <x-slot:header>
                        <a href="/staff" class="brand"><span class="sidebar__label">Downtown Studio</span></a>
                    </x-slot:header>
                    <x-ui.sidebar-section title="Today">
                        <x-ui.sidebar-item href="/staff" icon="calendar" :current="request()->routeIs('staff')">Schedule</x-ui.sidebar-item>
                        <x-ui.sidebar-item href="/staff/waitlist" icon="list" :count="$waiting" count-label="waiting">Waitlist</x-ui.sidebar-item>
                    </x-ui.sidebar-section>
                    <x-slot:footer>
                        <x-ui.sidebar-account :name="auth()->user()->name" description="Owner" />
                    </x-slot:footer>
                </x-ui.sidebar>
            </x-slot:sidebar>
            <x-slot:topbar>
                <a href="/staff" class="brand">Downtown Studio</a>
            </x-slot:topbar>

            {{ $slot }}
        </x-ui.app-shell>
        @endverbatim
    </x-docs.code>

    <h2>Items</h2>
    <ul>
        <li>An item with <code>href</code> is a link; without one it's a button, for actions like sign out or opening search.</li>
        <li><code>current</code> marks the page you're on, with <code>aria-current="page"</code> and a mark at its edge.</li>
        <li><code>count</code> shows a number at the end (nothing when it's 0); <code>count-label</code> says what it counts to screen readers ("3 waiting"). Collapsed, counts become a dot.</li>
    </ul>

    <h2>The account menu</h2>
    <p>Give <code>x-ui.sidebar-account</code> menu items and it becomes a button that opens them, beside the sidebar (or above the button on phones): profile, settings, sign out.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>The links are a <code>&lt;nav&gt;</code> named by <code>label</code>; section titles name their lists.</li>
        <li>App shell adds a "Skip to content" link first, and the page is a <code>&lt;main&gt;</code> landmark.</li>
        <li>On phones, opening the sidebar moves focus into it and makes the page behind inert; Escape, the close button, clicking outside or following a link close it, and focus goes back to the menu button.</li>
        <li>Collapsed, each link's name shows as a tooltip and is still its accessible name.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="sidebar" />
    <h3>Sidebar item</h3>
    <x-docs.props of="sidebar-item" />
    <h3>Sidebar section</h3>
    <x-docs.props of="sidebar-section" />
    <h3>Sidebar account</h3>
    <x-docs.props of="sidebar-account" />
    <h3>App shell</h3>
    <x-docs.props of="app-shell" />
</x-docs.layout>
