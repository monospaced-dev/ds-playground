@php
    // Today's appointments, shared with the Calendar page and the appointment drawer
    $today = \App\Support\DemoDay::all();
    $next = array_slice($today, 2, 4);
@endphp

<x-layout title="Preview">
    <div class="preview-head">
        <div>
            <h1 class="page-title">Today at Downtown Studio</h1>
            <p class="muted" style="margin: 0">Saturday, December 12 · 8 appointments · 3 stylists in</p>
        </div>
        <div class="row">
            <x-ui.avatar-stack :names="['Ana Reyes', 'Leo Park', 'Sam Diaz']" size="small" />
            <x-ui.button command="show-modal" commandfor="walk-in">
                <x-slot:leading><x-icon.plus /></x-slot:leading>
                Walk-in
            </x-ui.button>
            <x-ui.button variant="primary" href="{{ route('example') }}">New appointment</x-ui.button>
        </div>
    </div>

    <x-ui.banner variant="attention" title="Priya’s deposit is due" dismissible style="margin-bottom: var(--space-5)">
        Unpaid bookings are released 24 hours before the appointment.
        <x-slot:actions>
            <x-ui.button size="small" variant="primary" onclick="toast('Payment link sent to Priya')">Send payment link</x-ui.button>
            <x-ui.button size="small" variant="ghost">Mark as paid</x-ui.button>
        </x-slot:actions>
    </x-ui.banner>

    <div class="preview-stats">
        @foreach ([['Booked today', '$335.00', '+12% vs last Sat', 'success'], ['Open slots', '4', 'Next at 12:00 PM', 'neutral'], ['No-shows this week', '1', 'Down from 3', 'success'], ['Waitlist', '6', '2 want today', 'primary']] as [$label, $value, $note, $tone])
            <div class="card preview-stat">
                <span class="muted preview-stat__label">{{ $label }}</span>
                <span class="preview-stat__value">{{ $value }}</span>
                <x-ui.badge :variant="$tone">{{ $note }}</x-ui.badge>
            </div>
        @endforeach
    </div>

    <div class="preview-grid">
        <x-ui.table label="Today’s appointments" hover>
            <x-slot:header>
                <h2 class="table-bar__title">Schedule</h2>
                <span class="table-bar__spacer"></span>
                <x-ui.text-input type="search" size="small" name="q" aria-label="Search today’s appointments" placeholder="Search" style="width: 180px">
                    <x-slot:leading><x-icon.search /></x-slot:leading>
                </x-ui.text-input>
            </x-slot:header>
            <thead>
                <tr>
                    <th scope="col">Client</th>
                    <th scope="col">Stylist</th>
                    <th scope="col">Time</th>
                    <th scope="col" class="is-numeric">Price</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="is-shrink"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($today as $a)
                    @php
                        ['id' => $i, 'client' => $client, 'service' => $service, 'stylistName' => $stylist, 'time' => $time, 'status' => $status] = $a;
                        $price = '$'.number_format($a['price'], 2);
                    @endphp
                    <tr data-status="{{ $status }}">
                        <td>
                            <div class="cell-entity">
                                <x-ui.avatar :name="$client" decorative />
                                <div class="cell-entity__text">
                                    <button type="button" class="cell-entity__name cell-link" command="show-modal" commandfor="appointment"
                                        data-drawer-src="{{ route('appointments.show', $i) }}" data-drawer-title="{{ $client }}">{{ $client }}</button>
                                    <span class="cell-entity__meta">{{ $service }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="cell-entity" style="gap: var(--space-2)">
                                <x-ui.avatar :name="$stylist" size="small" decorative />
                                {{ $stylist }}
                            </div>
                        </td>
                        <td class="tabular-nums">{{ $time }}</td>
                        <td class="is-numeric">{{ $price }}</td>
                        <td><x-status :is="$status" /></td>
                        <td class="is-shrink">
                            <x-ui.icon-button variant="ghost" size="small" aria-label="Actions for {{ $client }}" popovertarget="pv-{{ $i }}-menu"><x-icon.dots /></x-ui.icon-button>
                            <x-ui.menu id="pv-{{ $i }}-menu" label="Actions for {{ $client }}" placement="bottom-end">
                                <x-ui.menu-item command="show-modal" commandfor="appointment" data-drawer-src="{{ route('appointments.show', $i) }}" data-drawer-title="{{ $client }}">
                                    <x-slot:icon><x-icon.info /></x-slot:icon>
                                    Open details
                                </x-ui.menu-item>
                                <x-ui.menu-item onclick="toast('{{ $client }} checked in')">
                                    <x-slot:icon><x-icon.check /></x-slot:icon>
                                    Check in
                                </x-ui.menu-item>
                                <x-ui.menu-item onclick="toast('Reminder sent to {{ $client }}')">
                                    <x-slot:icon><x-icon.bell /></x-slot:icon>
                                    Send reminder
                                </x-ui.menu-item>
                                <x-ui.menu-divider />
                                <x-ui.menu-item danger command="show-modal" commandfor="cancel-today">
                                    <x-slot:icon><x-icon.trash /></x-slot:icon>
                                    Cancel
                                </x-ui.menu-item>
                            </x-ui.menu>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-ui.table>

        <div class="stack" style="gap: var(--space-5)">
        <section class="stack" style="gap: var(--space-3)" aria-labelledby="up-next">
            <h2 class="section-title" id="up-next" style="margin: 0">Up next</h2>
            <div class="status-list">
                @foreach ($next as $a)
                    <div class="status-card" data-status="{{ $a['status'] }}">
                        <span class="status-card__time">{{ $a['time'] }}</span>
                        <span><button type="button" class="cell-link" command="show-modal" commandfor="appointment"
                            data-drawer-src="{{ route('appointments.show', $a['id']) }}" data-drawer-title="{{ $a['client'] }}">{{ $a['client'] }}</button><span class="status-card__meta">{{ $a['service'] }} · {{ $a['stylistName'] }}</span></span>
                        <x-status :is="$a['status']" />
                    </div>
                @endforeach
            </div>
        </section>

        <div class="card card-pad stack" style="gap: var(--space-4)">
            <h2 class="section-title" style="margin: 0">Quick booking</h2>
            <x-ui.form-control label="Client" name="pv_client">
                <x-ui.combobox :source="route('combobox.clients')" placeholder="Search clients">
                    <x-slot:leading><x-icon.user /></x-slot:leading>
                </x-ui.combobox>
            </x-ui.form-control>
            <x-ui.form-control label="Service" name="pv_service">
                <x-ui.combobox :options="\App\Support\DemoServices::options()" placeholder="Search services" />
            </x-ui.form-control>
            <x-ui.choice-group label="Time" name="pv_time" layout="inline" selected="12:00">
                <x-ui.radio value="12:00" label="12:00" />
                <x-ui.radio value="14:30" label="2:30" />
                <x-ui.radio value="16:00" label="4:00" />
            </x-ui.choice-group>
            <x-ui.toggle name="pv_remind" label="Text a reminder" checked />
            <x-ui.button variant="primary" block onclick="toast('Booked for 12:00 PM')">Book</x-ui.button>
        </div>
        </div>
    </div>

    <section class="card card-pad stack" style="gap: var(--space-4); margin-top: var(--space-5)" aria-labelledby="vocab">
        <div>
            <h2 class="section-title" id="vocab" style="margin: 0">Status vocabulary</h2>
            <p class="muted" style="margin: var(--space-1) 0 0">Every booking is always in exactly one of these. Same word, color and dot shape on every screen.</p>
        </div>
        <dl class="status-legend">
            @foreach (\App\Support\BookingStatus::ALL as $key => $s)
                <dt><x-status :is="$key" /></dt>
                <dd>{{ $s['meaning'] }}</dd>
            @endforeach
        </dl>
    </section>

    {{-- One drawer for every appointment: each button says which one to load --}}
    <x-ui.drawer id="appointment" title="Appointment" />

    <x-ui.dialog id="walk-in" title="Add a walk-in" description="Fits the next open slot with whoever is free.">
        <div class="stack" style="gap: var(--space-4)">
            <x-ui.form-control label="Name" name="walkin_name">
                <x-ui.text-input placeholder="Client name" />
            </x-ui.form-control>
            <x-ui.form-control label="Service" name="walkin_service">
                <x-ui.select :options="['Haircut', 'Beard trim', 'Blowout']" />
            </x-ui.form-control>
        </div>
        <x-slot:footer>
            <x-ui.button command="close" commandfor="walk-in">Cancel</x-ui.button>
            <x-ui.button variant="primary" command="close" commandfor="walk-in" onclick="toast('Walk-in added at 12:00 PM')">Add walk-in</x-ui.button>
        </x-slot:footer>
    </x-ui.dialog>

    <x-ui.dialog id="cancel-today" tone="danger" size="small" title="Cancel this appointment?" description="The client gets a cancellation email and the slot opens up.">
        <x-slot:footer>
            <x-ui.button command="close" commandfor="cancel-today" autofocus>Keep it</x-ui.button>
            <x-ui.button variant="danger" command="close" commandfor="cancel-today" onclick="toast('Appointment cancelled')">Cancel appointment</x-ui.button>
        </x-slot:footer>
    </x-ui.dialog>
</x-layout>
