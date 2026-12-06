<?php

namespace App\Support;

/** The salon's day as stages on a board. Each column sets the status a card gets when it lands there. */
final class DemoBoard
{
    public const COLUMNS = [
        'waiting' => ['title' => 'Waiting', 'tone' => 'info', 'status' => 'confirmed', 'holds' => ['pending', 'confirmed', 'deposit_due']],
        'here' => ['title' => 'Checked in', 'tone' => 'success', 'status' => 'checked_in', 'holds' => ['checked_in']],
        'chair' => ['title' => 'In the chair', 'tone' => 'primary', 'status' => 'in_service', 'holds' => ['in_service'], 'limit' => 3],
        'done' => ['title' => 'Done', 'tone' => 'neutral', 'status' => 'completed', 'holds' => ['completed']],
        'missed' => ['title' => 'Didn’t happen', 'tone' => 'danger', 'status' => 'no_show', 'holds' => ['no_show', 'cancelled']],
    ];

    /** The card's edge color: the status's badge color. */
    public static function tone(string $status): string
    {
        return BookingStatus::ALL[$status]['variant'];
    }

    public static function cards(string $column): array
    {
        return array_values(array_filter(DemoDay::all(), fn ($a) => in_array($a['status'], self::COLUMNS[$column]['holds'], true)));
    }
}
