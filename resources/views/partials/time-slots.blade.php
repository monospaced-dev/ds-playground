{{-- A day's open times. The booking calendar loads this with dsTimeSlots.load(). --}}
@php $s = \App\Support\DemoSlots::for($date); @endphp
<x-ui.time-slots :label="'Open times on '.\Carbon\CarbonImmutable::parse($date)->format('l, F j')" name="booking_time"
    :slots="$s['times']" :booked="$s['booked']" :limited="$s['limited']" :duration="45" hide-label>
    @if (in_array($date, \App\Support\DemoSlots::FULLY_BOOKED, true))
        <x-slot:none>
            <x-ui.empty-state size="small" icon="calendar" title="Fully booked" heading="p"
                description="Join the waitlist and we’ll text you if a time opens up.">
                <x-slot:actions>
                    <x-ui.button size="small" onclick="toast('Added to the waitlist')">Join waitlist</x-ui.button>
                </x-slot:actions>
            </x-ui.empty-state>
        </x-slot:none>
    @endif
</x-ui.time-slots>
