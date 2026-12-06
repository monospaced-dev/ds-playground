@php
    $badge = [
        'confirmed' => ['success', 'Confirmed'],
        'pending' => ['attention', 'Pending'],
        'completed' => ['neutral', 'Completed'],
        'cancelled' => ['danger', 'Cancelled'],
        'no_show' => ['danger', 'No-show'],
    ];
    $filterLabels = ['all' => 'All', 'confirmed' => 'Confirmed', 'pending' => 'Pending', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'no_show' => 'No-show'];
@endphp

<x-layout title="Data">
    <h1 class="page-title">Table, badge and avatar</h1>
    <p class="page-lead">For lists people scan all day. Numbers line up, status reads at a glance, and every person keeps the same color everywhere they appear.</p>

    <div class="stack">
        <section class="card card--padded">
            <h2 class="section-title">Badge</h2>
            <div class="row" style="margin-bottom: var(--space-4)">
                <x-ui.badge>Neutral</x-ui.badge>
                <x-ui.badge variant="primary">Primary</x-ui.badge>
                <x-ui.badge variant="success">Success</x-ui.badge>
                <x-ui.badge variant="attention">Attention</x-ui.badge>
                <x-ui.badge variant="danger">Danger</x-ui.badge>
                <x-ui.badge variant="info">Info</x-ui.badge>
            </div>
            <div class="row" style="margin-bottom: var(--space-4)">
                <x-ui.badge variant="success" dot>Confirmed</x-ui.badge>
                <x-ui.badge variant="attention" dot>Pending</x-ui.badge>
                <x-ui.badge dot>Completed</x-ui.badge>
                <x-ui.badge variant="danger" dot>No-show</x-ui.badge>
                <x-ui.badge variant="info" size="large">Large</x-ui.badge>
            </div>
            <div class="row">
                <span>Inbox <x-ui.badge solid>3</x-ui.badge></span>
                <span>Waitlist <x-ui.badge>12</x-ui.badge></span>
                <span>Gift cards <x-ui.badge variant="primary">New</x-ui.badge></span>
            </div>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">Avatar</h2>
            <div class="row" style="margin-bottom: var(--space-4)">
                @foreach (['xsmall', 'small', 'medium', 'large', 'xlarge'] as $size)
                    <x-ui.avatar name="Maria Lopez" :size="$size" />
                @endforeach
            </div>
            <div class="row" style="margin-bottom: var(--space-4)">
                @foreach (['Ana Reyes', 'Leo Park', 'Sam Diaz', 'Priya Shah', 'James Carter', 'Elena Petrova', 'Tom Becker'] as $name)
                    <x-ui.avatar :name="$name" size="large" />
                @endforeach
            </div>
            <div class="row">
                <x-ui.avatar name="Ana Reyes" size="large" status="available" />
                <x-ui.avatar name="Leo Park" size="large" status="busy" />
                <x-ui.avatar name="Sam Diaz" size="large" status="away" />
                <x-ui.avatar name="Downtown Studio" size="large" square />
                <x-ui.avatar name="Photo that fails" src="/img/missing.jpg" size="large" />
                <span style="margin-inline-start: var(--space-4)"></span>
                <x-ui.avatar-stack :names="['Ana Reyes', 'Leo Park', 'Sam Diaz', 'Priya Shah', 'James Carter']" max="3" />
            </div>
        </section>

        <section class="card card--padded" aria-labelledby="dl-title">
            <h2 class="section-title" id="dl-title">Description list</h2>
            <div class="dl-demo">
                <x-ui.description-list>
                    <x-ui.description-item label="Client">
                        <x-ui.avatar name="Maria Lopez" size="xsmall" decorative /> Maria Lopez
                    </x-ui.description-item>
                    <x-ui.description-item label="Phone" copy="(210) 555-0142">(210) 555-0142</x-ui.description-item>
                    <x-ui.description-item label="Email" copy="maria@example.com">maria@example.com</x-ui.description-item>
                    <x-ui.description-item label="Usual stylist">Ana Reyes</x-ui.description-item>
                    <x-ui.description-item label="Birthday" />
                    <x-ui.description-item label="Reminders">
                        <x-ui.badge variant="success" dot>Text</x-ui.badge>
                        <x-slot:actions><x-ui.button size="small" variant="ghost">Change</x-ui.button></x-slot:actions>
                    </x-ui.description-item>
                </x-ui.description-list>
                <x-ui.description-list layout="stacked" dividers>
                    <x-ui.description-item label="Booking code" copy="DT-48213"><code>DT-48213</code></x-ui.description-item>
                    <x-ui.description-item label="Cancellation policy">Free up to 24 hours before. After that, the $20 deposit is kept.</x-ui.description-item>
                    <x-ui.description-item label="Paid">$85.00 with Visa ending 4417</x-ui.description-item>
                </x-ui.description-list>
            </div>
            <p class="muted" style="margin: var(--space-4) 0 0; font-size: var(--text-small-size)">Hover a row with a copy button to see it. Birthday is empty, so it says so. The appointment drawer uses the small size.</p>
        </section>

        <section>
            <x-ui.table label="Appointments" hover selectable :density="$compact ? 'compact' : 'default'">
                <x-slot:header>
                    <h2 class="table-bar__title">Appointments</h2>
                    <x-ui.segmented-control label="Filter by status" size="small" :value="$status" style="margin-inline-start: var(--space-2)"
                        :options="collect($filterLabels)->map(fn ($text, $key) => ['label' => $text, 'href' => request()->fullUrlWithQuery(['status' => $key === 'all' ? null : $key])])->all()" />
                    <span class="table-bar__spacer"></span>
                    <x-ui.segmented-control label="Row density" size="small" :value="$compact ? 'compact' : 'comfortable'" :options="[
                        'comfortable' => ['label' => 'Comfortable', 'href' => request()->fullUrlWithQuery(['density' => null])],
                        'compact' => ['label' => 'Compact', 'href' => request()->fullUrlWithQuery(['density' => 'compact'])],
                    ]" />
                    <x-ui.button variant="primary" size="small">
                        <x-slot:leading><x-icon.plus /></x-slot:leading>
                        New appointment
                    </x-ui.button>
                </x-slot:header>

                <x-slot:bulk>
                    <x-ui.button size="small" onclick="toast('Reminders sent')">
                        <x-slot:leading><x-icon.bell /></x-slot:leading>
                        Send reminders
                    </x-ui.button>
                    <x-ui.button size="small" variant="danger" command="show-modal" commandfor="bulk-cancel">Cancel</x-ui.button>
                    <x-ui.button size="small" variant="ghost" data-select-clear>Clear</x-ui.button>
                </x-slot:bulk>

                <thead>
                    <tr>
                        <th scope="col" class="is-shrink">
                            <input type="checkbox" class="checkbox" data-select-all aria-label="Select all appointments" @disabled($rows->isEmpty())>
                        </th>
                        <x-ui.th sort="client">Client</x-ui.th>
                        <th scope="col">Service</th>
                        <th scope="col">Stylist</th>
                        <x-ui.th sort="when" default>When</x-ui.th>
                        <x-ui.th sort="price" numeric>Price</x-ui.th>
                        <x-ui.th sort="status">Status</x-ui.th>
                        <th scope="col" class="is-shrink"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $r)
                        <tr>
                            <td class="is-shrink">
                                <input type="checkbox" class="checkbox" data-select-row name="ids[]" value="{{ $r['id'] }}" aria-label="Select {{ $r['client'] }}">
                            </td>
                            <td>
                                <div class="cell-entity">
                                    <x-ui.avatar :name="$r['client']" decorative />
                                    <div class="cell-entity__text">
                                        <span class="cell-entity__name">{{ $r['client'] }}</span>
                                        <span class="cell-entity__meta">{{ $r['email'] }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $r['service'] }}</td>
                            <td>
                                <div class="cell-entity" style="gap: var(--space-2)">
                                    <x-ui.avatar :name="$r['stylist']" size="small" decorative />
                                    <span>{{ $r['stylist'] }}</span>
                                </div>
                            </td>
                            <td class="is-numeric" style="text-align: start">
                                {{ $r['when']->format('D, M j') }}
                                <span class="is-muted">· {{ $r['when']->format('g:i A') }}</span>
                            </td>
                            <td class="is-numeric">{{ $r['price'] > 0 ? '$'.number_format($r['price'], 2) : 'Free' }}</td>
                            <td><x-ui.badge :variant="$badge[$r['status']][0]" dot>{{ $badge[$r['status']][1] }}</x-ui.badge></td>
                            <td class="is-shrink">
                                <x-ui.icon-button variant="ghost" size="small" aria-label="Actions for {{ $r['client'] }}" popovertarget="row-{{ $r['id'] }}-menu"><x-icon.dots /></x-ui.icon-button>
                                <x-ui.menu id="row-{{ $r['id'] }}-menu" label="Actions for {{ $r['client'] }}" placement="bottom-end">
                                    <x-ui.menu-item onclick="toast('Reminder sent to {{ $r['client'] }}')">
                                        <x-slot:icon><x-icon.bell /></x-slot:icon>
                                        Send reminder
                                    </x-ui.menu-item>
                                    <x-ui.menu-item onclick="toast('Link copied')">
                                        <x-slot:icon><x-icon.copy /></x-slot:icon>
                                        Copy booking link
                                    </x-ui.menu-item>
                                    <x-ui.menu-divider />
                                    <x-ui.menu-item danger :disabled="in_array($r['status'], ['completed', 'cancelled'])" command="show-modal" commandfor="bulk-cancel">
                                        <x-slot:icon><x-icon.trash /></x-slot:icon>
                                        Cancel appointment
                                    </x-ui.menu-item>
                                </x-ui.menu>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty">
                            <td colspan="8">
                                <x-ui.empty-state icon="search" :title="'No '.strtolower($filterLabels[$status]).' appointments'"
                                    description="Nothing matches this filter. Appointments show up here as they’re booked.">
                                    <x-slot:actions>
                                        <x-ui.button size="small" :href="request()->fullUrlWithQuery(['status' => null])">Show all appointments</x-ui.button>
                                    </x-slot:actions>
                                </x-ui.empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <x-slot:footer>
                    <x-ui.pagination :paginator="$pages" noun="appointment" style="flex: 1" />
                    <span class="muted tabular-nums">Booked value <strong style="color: var(--fgColor-default)">${{ number_format($all->whereNotIn('status', ['cancelled'])->sum('price'), 2) }}</strong></span>
                </x-slot:footer>
            </x-ui.table>
        </section>
    </div>

    <x-ui.dialog id="bulk-cancel" tone="danger" size="small" title="Cancel these appointments?"
        description="Clients get a cancellation email and the times go back on the calendar. Deposits are refunded.">
        <x-slot:footer>
            <x-ui.button command="close" commandfor="bulk-cancel" autofocus>Keep them</x-ui.button>
            <x-ui.button variant="danger" command="close" commandfor="bulk-cancel" onclick="toast('Appointments cancelled')">Cancel appointments</x-ui.button>
        </x-slot:footer>
    </x-ui.dialog>
</x-layout>
