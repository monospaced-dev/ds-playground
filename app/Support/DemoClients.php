<?php

namespace App\Support;

use Illuminate\Support\Str;
use Monospaced\DesignSystem\Combobox;

/** A small fake client list for the playground's search demos. */
final class DemoClients
{
    // [name, phone, last visit]
    public const ALL = [
        ['Maria Lopez', '(210) 555-0142', 'Dec 5'], ['James Carter', '(210) 555-0187', 'Dec 3'],
        ['Priya Shah', '(210) 555-0113', 'Nov 30'], ['Daniel Kim', '(210) 555-0166', 'Nov 28'],
        ['Sofia Rossi', '(210) 555-0121', 'Nov 26'], ['Grace Liu', '(210) 555-0158', 'Nov 22'],
        ['Omar Haddad', '(210) 555-0190', 'Nov 20'], ['Hannah Wells', '(210) 555-0135', 'Nov 18'],
        ['Elena Petrova', '(210) 555-0174', 'Nov 15'], ['Marcus Johnson', '(210) 555-0109', 'Nov 12'],
        ['Aisha Bello', '(210) 555-0148', 'Nov 10'], ['Tom Becker', '(210) 555-0152', 'Nov 8'],
        ['Noah Williams', '(210) 555-0131', 'Nov 5'], ['José Martínez', '(210) 555-0177', 'Nov 2'],
        ['María José Rivera', '(210) 555-0163', 'Oct 30'], ['Lucas Moreau', '(210) 555-0119', 'Oct 28'],
        ['Chloé Dubois', '(210) 555-0184', 'Oct 25'], ['Ava Thompson', '(210) 555-0127', 'Oct 22'],
        ['Mateo García', '(210) 555-0195', 'Oct 19'], ['Isabella Cruz', '(210) 555-0138', 'Oct 15'],
        ['Ethan Brooks', '(210) 555-0144', 'Oct 12'], ['Mia Nguyen', '(210) 555-0170', 'Oct 9'],
        ['Liam O’Connor', '(210) 555-0116', 'Oct 6'], ['Zoe Park', '(210) 555-0182', 'Oct 3'],
        ['Camila Torres', '(210) 555-0125', 'Sep 30'], ['Benjamin Adler', '(210) 555-0156', 'Sep 26'],
        ['Fatima Khan', '(210) 555-0193', 'Sep 22'], ['Diego Ramírez', '(210) 555-0111', 'Sep 18'],
        ['Emily Chen', '(210) 555-0168', 'Sep 14'], ['Marisol Vega', '(210) 555-0140', 'Sep 10'],
    ];

    /** Search by name or phone, ignoring case and accents. Empty search: the most recent clients. */
    public static function search(string $q, int $limit = 8): array
    {
        $fold = fn (string $s) => Str::lower(Str::ascii($s));
        $q = $fold(trim($q));
        $digits = preg_replace('/\D/', '', $q);

        $rows = collect(self::ALL)->map(fn ($c, $i) => ['id' => $i + 1, 'name' => $c[0], 'phone' => $c[1], 'last' => $c[2]]);
        if ($q !== '') {
            $rows = $rows->filter(fn ($c) => str_contains($fold($c['name']), $q)
                || ($digits !== '' && strlen($digits) >= 3 && str_contains(preg_replace('/\D/', '', $c['phone']), $digits)))
                ->sortBy(fn ($c) => str_starts_with($fold($c['name']), $q) ? 0 : 1);
        }

        return Combobox::options($rows->take($limit)->map(fn ($c) => [
            'value' => $c['id'],
            'label' => $c['name'],
            'description' => "{$c['phone']} · Last visit {$c['last']}",
            'avatar' => true,
        ]));
    }

    public static function name(int|string $id): ?string
    {
        return self::ALL[(int) $id - 1][0] ?? null;
    }
}
