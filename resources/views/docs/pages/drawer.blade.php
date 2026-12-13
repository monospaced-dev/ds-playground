<x-docs.layout :page="$page">
    <x-docs.example file="drawer.details" heading="Details" />

    <h2>Usage</h2>
    <p>A panel that slides in from the side for details and actions, without leaving the list or schedule behind it. On phones it's a bottom sheet. Like a dialog, focus stays inside, Escape and clicking outside close it, and focus goes back to the button that opened it.</p>
    <p>Open it with <code>command="show-modal"</code> and <code>commandfor</code>; any button with <code>data-drawer-close</code> closes it.</p>

    <h2>Loading the contents</h2>
    <p>One drawer can show any record. The button says where to load from; the endpoint returns an <code>x-ui.drawer-panel</code> (a whole page is fine too: the panel is taken out of it). While it loads, the header shows <code>data-drawer-title</code> and the body shows placeholder lines; if it fails, it says so and offers Try again.</p>
    <x-docs.code>
        @verbatim
        <button command="show-modal" commandfor="appointment"
            data-drawer-src="{{ route('appointments.show', $a) }}" data-drawer-title="{{ $a->client }}">
            {{ $a->client }}
        </button>

        <x-ui.drawer id="appointment" title="Appointment" />
        @endverbatim
    </x-docs.code>
    <x-docs.code label="resources/views/appointments/show.blade.php">
        @verbatim
        <x-ui.drawer-panel :title="$a->client" :description="$a->summary">
            <x-slot:meta><x-ui.status :is="$a->status" /></x-slot:meta>
            ...
            <x-slot:footer>
                <x-ui.button data-drawer-close>Close</x-ui.button>
            </x-slot:footer>
        </x-ui.drawer-panel>
        @endverbatim
    </x-docs.code>

    <h2>In Livewire</h2>
    <p>Put <code>wire:ignore.self</code> on the drawer, so Livewire updates its contents but leaves it open, and open or close it with <code>$this-&gt;dispatch('drawer', id: 'appointment', open: true)</code>.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>The title is the drawer's accessible name; the close button is labelled "Close".</li>
        <li>The body scrolls on its own, so the header and the footer's actions stay in reach.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="drawer" />
    <h3>Drawer panel</h3>
    <x-docs.props of="drawer-panel" />
</x-docs.layout>
