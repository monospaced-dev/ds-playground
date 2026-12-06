<?php

namespace App\Support;

/**
 * The booking status vocabulary (playground experiment).
 *
 * Order follows a booking's life: requested, confirmed, arrived, in service, done.
 * The two that end a booking early (no-show, cancelled) come last.
 */
final class BookingStatus
{
    public const ALL = [
        'pending' => ['label' => 'Pending', 'variant' => 'neutral', 'meaning' => 'Requested, not confirmed yet'],
        'confirmed' => ['label' => 'Confirmed', 'variant' => 'info', 'meaning' => 'Booked and confirmed'],
        'deposit_due' => ['label' => 'Deposit due', 'variant' => 'attention', 'meaning' => 'Released if unpaid 24 hours before'],
        'checked_in' => ['label' => 'Checked in', 'variant' => 'success', 'meaning' => 'Arrived and waiting'],
        'in_service' => ['label' => 'In the chair', 'variant' => 'primary', 'meaning' => 'Service has started'],
        'completed' => ['label' => 'Completed', 'variant' => 'neutral', 'meaning' => 'Finished and paid'],
        'no_show' => ['label' => 'No-show', 'variant' => 'danger', 'meaning' => 'Didn’t arrive, fee may apply'],
        'cancelled' => ['label' => 'Cancelled', 'variant' => 'neutral', 'meaning' => 'Called off, slot released'],
    ];
}
