{{-- The appointment on its own page. Drawers load this URL and take just the panel. --}}
<x-layout :title="$a['client']">
    <p class="muted" style="margin: 0 0 var(--space-3)"><a href="{{ route('preview') }}">Today</a> / {{ $a['client'] }}</p>
    <div class="appt-page">
        @include('partials.appointment-panel', ['a' => $a])
    </div>
</x-layout>
