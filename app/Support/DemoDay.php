<?php

namespace App\Support;

use Monospaced\DesignSystem\Calendar;

/**
 * Saturday, December 12 at Downtown Studio: the appointments the Preview table,
 * the Calendar schedule and the appointment drawer all show.
 */
final class DemoDay
{
    public const STYLISTS = ['ana' => 'Ana Reyes', 'leo' => 'Leo Park', 'sam' => 'Sam Diaz'];

    // id => [client, service, stylist, start, end, price, status, lane, lanes]
    public const ALL = [
        1 => ['Grace Liu', 'Trim', 'leo', '08:30', '09:00', 35, 'completed'],
        2 => ['Omar Haddad', 'Beard trim', 'sam', '09:00', '09:30', 25, 'no_show'],
        3 => ['Maria Lopez', 'Color', 'ana', '09:30', '11:30', 85, 'in_service', 0, 2],
        4 => ['James Carter', 'Haircut', 'leo', '10:15', '10:45', 40, 'checked_in'],
        5 => ['Priya Shah', 'Blowout', 'ana', '11:00', '11:45', 45, 'deposit_due', 1, 2],
        6 => ['Daniel Kim', 'Haircut', 'sam', '13:30', '14:00', 40, 'confirmed'],
        7 => ['Hannah Wells', 'Consultation', 'ana', '14:15', '14:45', 0, 'cancelled'],
        8 => ['Sofia Rossi', 'Color and cut', 'ana', '15:00', '17:00', 125, 'pending'],
    ];

    private const NOTES = [
        1 => 'Likes it a little shorter at the back.',
        3 => 'Allergic to PPD; use the ammonia-free line. Coffee, oat milk.',
        5 => 'Running 10 minutes late, texted at 10:40.',
        8 => 'Bringing reference photos. Wants to go two shades lighter.',
    ];

    public static function all(): array
    {
        return array_map(fn ($id) => self::find($id), array_keys(self::ALL));
    }

    public static function find(int|string $id): ?array
    {
        $r = self::ALL[(int) $id] ?? null;
        if (! $r) {
            return null;
        }
        [$client, $service, $stylist, $start, $end, $price, $status] = $r;
        $from = Calendar::minutes($start);
        $to = Calendar::minutes($end);
        $phone = collect(DemoClients::ALL)->firstWhere(0, $client)[1] ?? null;

        return [
            'id' => (int) $id,
            'client' => $client,
            'service' => $service,
            'stylist' => $stylist,
            'stylistName' => self::STYLISTS[$stylist],
            'start' => $start,
            'end' => $end,
            'time' => Calendar::clock($from),
            'span' => Calendar::span($from, $to),
            'duration' => self::duration($to - $from),
            'price' => $price,
            'status' => $status,
            'lane' => $r[7] ?? 0,
            'lanes' => $r[8] ?? 1,
            'phone' => $phone,
            'note' => self::NOTES[$id] ?? null,
            'history' => self::history($status, $start),
            'next' => [
                'pending' => 'Confirm', 'confirmed' => 'Check in', 'checked_in' => 'Start service',
                'in_service' => 'Check out', 'deposit_due' => 'Send payment link',
            ][$status] ?? 'Book again',
        ];
    }

    private static function duration(int $minutes): string
    {
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;

        return trim(($h ? "{$h} hr " : '').($m ? "{$m} min" : ''));
    }

    /** What happened to this booking, oldest first: [what, when, tone] */
    private static function history(string $status, string $start): array
    {
        $at = fn (int $offset) => Calendar::clock(Calendar::minutes($start) + $offset);
        $h = [['Booked online', 'Dec 1, 3:12 PM', 'neutral']];
        $h[] = $status === 'pending' ? ['Waiting for the client to confirm', 'Dec 1', 'attention'] : ['Confirmed by text', 'Dec 1, 3:40 PM', 'neutral'];
        if ($status === 'deposit_due') {
            $h[] = ['Deposit of $20 requested', 'Dec 9', 'attention'];
        }
        if ($status === 'cancelled') {
            return [...$h, ['Cancelled by the client', 'Dec 10, 6:05 PM', 'danger']];
        }
        $h[] = ['Reminder sent', 'Dec 11, 9:00 AM', 'neutral'];

        return match ($status) {
            'checked_in' => [...$h, ['Checked in', $at(-6), 'success']],
            'in_service' => [...$h, ['Checked in', $at(-6), 'success'], ['Service started', $at(1), 'primary']],
            'completed' => [...$h, ['Checked in', $at(-3), 'success'], ['Paid $35 with Visa ending 4417', $at(32), 'success']],
            'no_show' => [...$h, ['Marked as no-show', $at(20), 'danger']],
            default => $h,
        };
    }
}
