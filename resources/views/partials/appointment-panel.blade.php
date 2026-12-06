{{-- One appointment as a drawer panel. The drawer loads it; the full page shows it too. --}}
@php
    $m = 'appt-'.$a['id'];
    $prices = $a['price'] ? '$'.number_format($a['price'], 2) : 'No charge';
@endphp
<x-ui.drawer-panel :title="$a['client']" :description="$a['service'].' · Sat, Dec 12 · '.$a['span']">
    <x-slot:meta><x-ui.status :is="$a['status']" /></x-slot:meta>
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
            <x-ui.description-list size="small" class="appt-details">
                <x-ui.description-item label="Stylist">
                    <x-ui.avatar :name="$a['stylistName']" size="xsmall" decorative /> {{ $a['stylistName'] }}
                </x-ui.description-item>
                <x-ui.description-item label="Time">{{ $a['span'] }}</x-ui.description-item>
                <x-ui.description-item label="Length">{{ $a['duration'] }}</x-ui.description-item>
                <x-ui.description-item label="Price">{{ $prices }}</x-ui.description-item>
                <x-ui.description-item label="Phone" :copy="$a['phone']">
                    @if ($a['phone'])<a href="tel:{{ preg_replace('/\D/', '', $a['phone']) }}">{{ $a['phone'] }}</a>@endif
                </x-ui.description-item>
            </x-ui.description-list>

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
                <x-ui.timeline density="compact">
                    @foreach ($a['history'] as [$what, $when, $tone])
                        <x-ui.timeline-item :tone="$tone" :title="$what" :time="$when" />
                    @endforeach
                </x-ui.timeline>
        </x-slot:history>
    </x-ui.tabs>

    <x-slot:footer>
        <x-ui.button data-drawer-close onclick="toast('Opening the calendar to reschedule…')">Reschedule</x-ui.button>
        <x-ui.button variant="primary" data-drawer-close onclick="toast('{{ $a['next'] }}: {{ $a['client'] }}')">{{ $a['next'] }}</x-ui.button>
    </x-slot:footer>
</x-ui.drawer-panel>
