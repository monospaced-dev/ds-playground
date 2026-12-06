{{--
    Status (playground only, an experiment for the design system).

    One fixed list of booking states. Each state always gets the same word, color and dot
    shape, everywhere it appears: tables, cards, calendars. Use the key, never a free-form
    label, so "Deposit due" can't turn into "Awaiting deposit" on another screen.

    <x-status is="confirmed" />

    Pair a row or card with the same key to give it the colored edge:
    <tr data-status="confirmed"> or <div class="card" data-status="confirmed">
--}}
@props(['is'])

@php
    $all = \App\Support\BookingStatus::ALL;
    $status = $all[$is] ?? throw new InvalidArgumentException("Unknown status [{$is}]. Use one of: " . implode(', ', array_keys($all)));
@endphp

<x-ui.badge :variant="$status['variant']" dot data-status="{{ $is }}" {{ $attributes }}>{{ $status['label'] }}</x-ui.badge>
