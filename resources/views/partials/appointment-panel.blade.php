{{-- One appointment as a drawer panel. The drawer loads it; the full page shows it too. --}}
@php
    $m = 'appt-'.$a['id'];
    $prices = $a['price'] ? '$'.number_format($a['price'], 2) : 'No charge';
@endphp
<x-ui.drawer-panel :title="$a['client']" :description="$a['service'].' · Sat, Dec 12 · '.$a['span']">
    <x-slot:meta><x-status :is="$a['status']" /></x-slot:meta>
    <x-slot:actions>
        <x-ui.icon-button variant="ghost" size="small" aria-label="More actions for {{ $a['client'] }}" popovertarget="{{ $m }}-more"><x-icon.dots /></x-ui.icon-button>
        <x-ui.menu id="{{ $m }}-more" label="More actions for {{ $a['client'] }}" placement="bottom-end">
            <x-ui.menu-item onclick="toast('Reminder sent to {{ $a['client'] }}')">
                <x-slot:icon><x-icon.bell /></x-slot:icon>
                Send reminder
            </x-ui.menu-item>
            <x-ui.menu-item onclick="toast('Booking link copied')">
                <x-slot:icon><x-icon.copy /></x-slot:icon>
                Copy booking link
            </x-ui.menu-item>
            <x-ui.menu-divider />
            <x-ui.menu-item danger onclick="toast({ message: 'Appointment cancelled', variant: 'info' })">
                <x-slot:icon><x-icon.trash /></x-slot:icon>
                Cancel appointment
            </x-ui.menu-item>
        </x-ui.menu>
    </x-slot:actions>

    <x-ui.tabs label="Appointment" :id="$m" :tabs="['details' => 'Details', 'history' => ['label' => 'History', 'count' => count($a['history'])]]" class="appt-tabs">
        <x-slot:details>
            <dl class="appt-details">
                <dt>Stylist</dt>
                <dd><span class="appt-details__who"><x-ui.avatar :name="$a['stylistName']" size="xsmall" decorative /> {{ $a['stylistName'] }}</span></dd>
                <dt>Time</dt>
                <dd class="tabular-nums">{{ $a['span'] }}</dd>
                <dt>Length</dt>
                <dd>{{ $a['duration'] }}</dd>
                <dt>Price</dt>
                <dd class="tabular-nums">{{ $prices }}</dd>
                @if ($a['phone'])
                    <dt>Phone</dt>
                    <dd><a href="tel:{{ preg_replace('/\D/', '', $a['phone']) }}" class="tabular-nums">{{ $a['phone'] }}</a></dd>
                @endif
            </dl>

            <section class="appt-section" aria-labelledby="{{ $m }}-notes">
                <h3 class="appt-section__title" id="{{ $m }}-notes">Notes</h3>
                @if ($a['note'])
                    <p class="appt-note">{{ $a['note'] }}</p>
                @else
                    <p class="muted appt-note">No notes for this client.</p>
                @endif
            </section>
        </x-slot:details>
        <x-slot:history>
                <ol class="appt-history">
                    @foreach ($a['history'] as [$what, $when, $tone])
                        <li class="appt-history__item appt-history__item--{{ $tone }}">
                            <span class="appt-history__what">{{ $what }}</span>
                            <span class="appt-history__when">{{ $when }}</span>
                        </li>
                    @endforeach
                </ol>
        </x-slot:history>
    </x-ui.tabs>

    <x-slot:footer>
        <x-ui.button data-drawer-close onclick="toast('Opening the calendar to reschedule…')">Reschedule</x-ui.button>
        <x-ui.button variant="primary" data-drawer-close onclick="toast('{{ $a['next'] }}: {{ $a['client'] }}')">{{ $a['next'] }}</x-ui.button>
    </x-slot:footer>
</x-ui.drawer-panel>
