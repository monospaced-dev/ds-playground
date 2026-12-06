@php
    $appointments = [
        ['id' => 1, 'client' => 'Maria Lopez', 'service' => 'Color', 'time' => 'Thu, Dec 10 · 2:30 PM', 'with' => 'Ana Reyes'],
        ['id' => 2, 'client' => 'James Carter', 'service' => 'Haircut', 'time' => 'Thu, Dec 10 · 4:00 PM', 'with' => 'Leo Park'],
        ['id' => 3, 'client' => 'Priya Shah', 'service' => 'Blowout', 'time' => 'Fri, Dec 11 · 10:15 AM', 'with' => 'Ana Reyes'],
    ];
    $times = ['09:00' => '9:00 AM', '10:30' => '10:30 AM', '13:00' => '1:00 PM', '14:30' => '2:30 PM', '16:00' => '4:00 PM'];
    $rescheduleFailed = $errors->hasAny(['date', 'time']);
@endphp

<x-layout title="Overlays">
    <h1 class="page-title">Dialog, drawer and menu</h1>
    <p class="page-lead">All three live in the browser's top layer: native <code>&lt;dialog&gt;</code> and the Popover API. Escape closes them, focus moves in and comes back, and nothing needs a z-index.</p>

    <div class="stack">
        <section class="card card--padded">
            <h2 class="section-title">Dialog</h2>
            <div class="row">
                <x-ui.button command="show-modal" commandfor="deposit-info">What's a deposit?</x-ui.button>
                <x-ui.button command="show-modal" commandfor="reschedule">
                    <x-slot:leading><x-icon.calendar /></x-slot:leading>
                    Reschedule
                </x-ui.button>
                <x-ui.button variant="danger" command="show-modal" commandfor="cancel-appointment">Cancel appointment</x-ui.button>
            </div>
            <p class="muted" style="margin-bottom: 0">Try Escape, clicking outside, and Tab. The reschedule form validates on the server and reopens with its errors.</p>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">Drawer</h2>
            <div class="row">
                <x-ui.button command="show-modal" commandfor="edit-client">
                    <x-slot:leading><x-icon.user /></x-slot:leading>
                    Edit client
                </x-ui.button>
                <x-ui.button command="show-modal" commandfor="filters">Filters</x-ui.button>
                <x-ui.button command="show-modal" commandfor="appointment" data-drawer-src="{{ route('appointments.show', 3) }}" data-drawer-title="Maria Lopez">Load an appointment</x-ui.button>
                <x-ui.button command="show-modal" commandfor="appointment" data-drawer-src="/appointments/999" data-drawer-title="Missing appointment">Load one that fails</x-ui.button>
            </div>
            <p class="muted" style="margin-bottom: 0">A form on the right, filters on the left, and one drawer that loads any appointment from the server: placeholder lines while it loads, and Try again if it fails. On a phone, drawers come up from the bottom.</p>
        </section>

        <section class="card card--padded" aria-labelledby="palette-title">
            <h2 class="section-title" id="palette-title">Command palette</h2>
            <div class="row">
                <x-ui.button command="show-modal" commandfor="palette">
                    <x-slot:leading><x-icon.search /></x-slot:leading>
                    Search or jump to…
                    <x-slot:trailing><kbd>⌘K</kbd></x-slot:trailing>
                </x-ui.button>
                <span class="muted" style="font-size: var(--text-small-size)">Or press ⌘K (Ctrl+K) on any page.</span>
            </div>
            <p class="muted" style="margin-bottom: 0">Type a page (<code>cal</code>), an action (<code>dark</code>), a client (<code>maria</code>, <code>jose</code>) or a phone number (<code>0142</code>). Arrow keys move, Enter goes. Pages you open show up under Recent next time.</p>
        </section>

        <section class="card card--padded" aria-labelledby="tooltip-title">
            <h2 class="section-title" id="tooltip-title">Tooltip</h2>
            <div class="tt-row">
                <div class="tt-toolbar" role="toolbar" aria-label="Appointment">
                    <x-ui.icon-button variant="ghost" aria-label="Send reminder" data-tooltip-shortcut="R"><x-icon.bell /></x-ui.icon-button>
                    <x-ui.icon-button variant="ghost" aria-label="Reschedule" data-tooltip-shortcut="⇧S"><x-icon.calendar /></x-ui.icon-button>
                    <x-ui.icon-button variant="ghost" aria-label="Copy booking link" data-tooltip-shortcut="⌘C"><x-icon.copy /></x-ui.icon-button>
                    <x-ui.icon-button variant="ghost" aria-label="Cancel appointment" disabled><x-icon.trash /></x-ui.icon-button>
                </div>
                <span class="muted" style="font-size: var(--text-small-size)">Deposit
                    <button type="button" class="tt-info" data-tooltip="A $20 deposit holds the spot. It comes off the final price, and it’s kept if they cancel within 24 hours."><x-icon.info aria-hidden="true" /><span class="sr-only">About deposits</span></button>
                </span>
                <x-ui.button size="small" data-tooltip="Opens in the drawer" data-tooltip-placement="bottom">Hover me</x-ui.button>
            </div>
            <p class="muted" style="margin-bottom: 0">Hover and wait a moment; then move along the toolbar and the next ones show right away. Tab to a button and it shows at once. Every icon-only button in the playground has one now (the header’s color switch too). Disabled buttons don’t.</p>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">Menu</h2>

            <div class="row" style="margin-bottom: var(--space-4)">
                <x-ui.button popovertarget="sort-menu">
                    Sort by
                    <x-slot:trailing><x-icon.chevron-down /></x-slot:trailing>
                </x-ui.button>
                <span class="muted">Arrow keys move, letters jump, Escape closes.</span>
            </div>

            <ul class="appt-list" role="list">
                @foreach ($appointments as $a)
                    <li class="appt-row">
                        <x-ui.avatar :name="$a['client']" decorative />
                        <div class="appt-main">
                            <span class="appt-client">{{ $a['client'] }}</span>
                            <span class="muted">{{ $a['service'] }} with {{ $a['with'] }}</span>
                        </div>
                        <span class="appt-time muted">{{ $a['time'] }}</span>
                        <x-ui.icon-button variant="ghost" aria-label="Actions for {{ $a['client'] }}" popovertarget="appt-{{ $a['id'] }}-menu">
                            <x-icon.dots />
                        </x-ui.icon-button>

                        <x-ui.menu id="appt-{{ $a['id'] }}-menu" label="Actions for {{ $a['client'] }}" placement="bottom-end">
                            <x-ui.menu-item command="show-modal" commandfor="reschedule">
                                <x-slot:icon><x-icon.calendar /></x-slot:icon>
                                Reschedule
                            </x-ui.menu-item>
                            <x-ui.menu-item onclick="toast('Reminder sent to {{ $a['client'] }}')">
                                <x-slot:icon><x-icon.bell /></x-slot:icon>
                                Send reminder
                            </x-ui.menu-item>
                            <x-ui.menu-item onclick="toast('Link copied')" hint="⌘C">
                                <x-slot:icon><x-icon.copy /></x-slot:icon>
                                Copy booking link
                            </x-ui.menu-item>
                            <x-ui.menu-item disabled>
                                <x-slot:icon><x-icon.user /></x-slot:icon>
                                Change stylist
                            </x-ui.menu-item>
                            <x-ui.menu-divider />
                            <x-ui.menu-item danger command="show-modal" commandfor="cancel-appointment">
                                <x-slot:icon><x-icon.trash /></x-slot:icon>
                                Cancel appointment
                            </x-ui.menu-item>
                        </x-ui.menu>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <x-ui.menu id="sort-menu" label="Sort appointments">
        <x-ui.menu-heading>Sort by</x-ui.menu-heading>
        <x-ui.menu-item onclick="toast({ message: 'Sorted by time', variant: 'info' })" hint="T">Time</x-ui.menu-item>
        <x-ui.menu-item onclick="toast({ message: 'Sorted by client', variant: 'info' })" hint="C">Client</x-ui.menu-item>
        <x-ui.menu-item onclick="toast({ message: 'Sorted by stylist', variant: 'info' })" hint="S">Stylist</x-ui.menu-item>
        <x-ui.menu-divider />
        <x-ui.menu-item href="{{ route('overlays') }}">Reset</x-ui.menu-item>
    </x-ui.menu>

    {{-- Dialogs live at the end of the page; any button can open them with commandfor --}}

    <x-ui.drawer id="edit-client" title="Edit client" description="Maria Lopez · client since 2023">
        <form id="edit-client-form" class="stack" style="gap: var(--space-4)" novalidate>
            <x-ui.form-control label="Name" name="ec_name">
                <x-ui.text-input value="Maria Lopez" autocomplete="off" />
            </x-ui.form-control>
            <x-ui.form-control label="Phone" name="ec_phone">
                <x-ui.text-input type="tel" value="(210) 555-0142" />
            </x-ui.form-control>
            <x-ui.form-control label="Email" name="ec_email" optional>
                <x-ui.text-input type="email" value="maria@example.com" />
            </x-ui.form-control>
            <x-ui.form-control label="Usual stylist" name="ec_stylist">
                <x-ui.combobox :options="\App\Support\DemoServices::stylists()" value="ana" />
            </x-ui.form-control>
            <x-ui.form-control label="Notes" name="ec_notes" hint="Only staff see these.">
                <x-ui.textarea rows="4">Allergic to PPD; use the ammonia-free line. Coffee, oat milk.</x-ui.textarea>
            </x-ui.form-control>
            <x-ui.toggle name="ec_reminders" label="Text appointment reminders" checked />
        </form>
        <x-slot:footer>
            <x-ui.button data-drawer-close>Cancel</x-ui.button>
            <x-ui.button variant="primary" type="submit" form="edit-client-form">Save changes</x-ui.button>
        </x-slot:footer>
    </x-ui.drawer>

    <x-ui.drawer id="filters" title="Filters" side="start" size="small">
        <div class="stack" style="gap: var(--space-5)">
            <x-ui.choice-group label="Status" name="f_status[]" :selected="['confirmed', 'checked_in']">
                @foreach (['confirmed' => 'Confirmed', 'checked_in' => 'Checked in', 'deposit_due' => 'Deposit due', 'pending' => 'Pending', 'no_show' => 'No-show'] as $v => $l)
                    <x-ui.checkbox :value="$v" :label="$l" />
                @endforeach
            </x-ui.choice-group>
            <x-ui.choice-group label="Stylist" name="f_stylist" selected="all">
                <x-ui.radio value="all" label="Everyone" />
                <x-ui.radio value="ana" label="Ana Reyes" />
                <x-ui.radio value="leo" label="Leo Park" />
                <x-ui.radio value="sam" label="Sam Diaz" />
            </x-ui.choice-group>
        </div>
        <x-slot:footer>
            <x-ui.button variant="ghost" onclick="this.closest('dialog').querySelectorAll('input[type=checkbox]').forEach(c => c.checked = false)">Clear</x-ui.button>
            <x-ui.button variant="primary" data-drawer-close onclick="toast({ message: 'Filters applied', variant: 'info' })">Show results</x-ui.button>
        </x-slot:footer>
    </x-ui.drawer>

    <x-ui.drawer id="appointment" title="Appointment" />

    <script>
        document.getElementById("edit-client-form").addEventListener("submit", (event) => {
            event.preventDefault();
            event.target.closest("dialog").close();
            toast({ message: "Client saved", variant: "success" });
        });
    </script>

    <x-ui.dialog id="deposit-info" title="What's a deposit?" size="small">
        <p style="margin: 0">A $20 deposit holds your spot. It comes off the final price, and you get it back if you cancel more than 24 hours ahead.</p>
        <x-slot:footer>
            <x-ui.button variant="primary" command="close" commandfor="deposit-info" autofocus>Got it</x-ui.button>
        </x-slot:footer>
    </x-ui.dialog>

    <x-ui.dialog id="cancel-appointment" tone="danger" size="small"
        title="Cancel this appointment?"
        description="Maria will get a cancellation email and the time goes back on the calendar. The $20 deposit is refunded.">
        <x-slot:footer>
            <x-ui.button command="close" commandfor="cancel-appointment" autofocus>Keep appointment</x-ui.button>
            <form method="POST" action="{{ route('overlays.cancel') }}">
                @csrf
                <x-ui.button variant="danger" type="submit">Cancel appointment</x-ui.button>
            </form>
        </x-slot:footer>
    </x-ui.dialog>

    <x-ui.dialog id="reschedule" title="Reschedule" description="Color with Ana Reyes, 2 hours." :open="$rescheduleFailed">
        <form id="reschedule-form" method="POST" action="{{ route('overlays.reschedule') }}" class="form" data-loading-on-submit novalidate>
            @csrf
            <div class="form-row">
                <x-ui.form-control label="Date" name="date">
                    <x-ui.text-input type="date" :value="now()->addDays(2)->toDateString()" :min="now()->toDateString()" />
                </x-ui.form-control>
                <x-ui.form-control label="Time" name="time">
                    <x-ui.select :options="$times" placeholder="Pick a time" />
                </x-ui.form-control>
            </div>
            <x-ui.form-control label="Note to client" name="note" optional hint="Sent with the new time.">
                <x-ui.textarea rows="2" maxlength="300" />
            </x-ui.form-control>
        </form>
        <x-slot:footer>
            <x-ui.button command="close" commandfor="reschedule">Cancel</x-ui.button>
            <x-ui.button variant="primary" type="submit" form="reschedule-form">Save new time</x-ui.button>
        </x-slot:footer>
    </x-ui.dialog>
</x-layout>
