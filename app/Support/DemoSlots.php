<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Open times for the booking demo. The calendar's dots and the times each day loads come
 * from here, so "1 opening left" on the calendar is one open time when you click the day.
 */
final class DemoSlots
{
    public const TODAY = '2026-12-12';
    public const NOW = '10:40';
    public const FULLY_BOOKED = ['2026-12-19', '2026-12-24', '2026-12-25'];

    // date => open times that day; days not listed get a steady five or so
    private const OPENINGS = [
        '2026-12-14' => 6, '2026-12-15' => 5, '2026-12-16' => 1, '2026-12-17' => 4,
        '2026-12-18' => 2, '2026-12-21' => 7, '2026-12-22' => 6, '2026-12-23' => 1,
    ];

    /** Calendar marks: green for open days, amber when nearly full. */
    public static function marks(): array
    {
        $marks = [];
        foreach (self::OPENINGS as $date => $n) {
            $marks[$date] = ['tone' => $n <= 2 ? 'attention' : 'success', 'label' => $n === 1 ? '1 opening left' : ($n <= 2 ? "{$n} openings left" : "{$n} openings")];
        }

        return $marks;
    }

    /** Every half hour from 9 to 5: open, booked, or open with few places left. */
    public static function for(string $date): array
    {
        $day = CarbonImmutable::parse($date);
        $all = [];
        for ($m = 9 * 60; $m < 17 * 60; $m += 30) {
            $all[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
        }
        // Today, the morning is already gone
        if ($date === self::TODAY) {
            $all = array_values(array_filter($all, fn ($t) => $t > self::NOW));
        }
        if ($day->isSunday() || in_array($date, self::FULLY_BOOKED, true) || $date < self::TODAY) {
            return ['times' => $all, 'booked' => $all, 'limited' => []];
        }

        // A stable shuffle per date, so the same day always shows the same times
        $order = $all;
        usort($order, fn ($a, $b) => crc32($date.$a) <=> crc32($date.$b));
        $n = min(count($all), self::OPENINGS[$date] ?? 5);
        $open = array_slice($order, 0, $n);
        $limited = [];
        foreach (array_slice($open, 0, $n > 2 ? 2 : 0) as $i => $t) {
            $limited[$t] = $i + 1;
        }

        return ['times' => $all, 'booked' => array_values(array_diff($all, $open)), 'limited' => $limited];
    }
}
