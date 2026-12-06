<?php

namespace App\Support;

final class DemoServices
{
    public static function options(): array
    {
        $o = fn ($value, $label, $group, $description, $disabled = false) => compact('value', 'label', 'group', 'description', 'disabled');

        return [
            $o('haircut', 'Haircut', 'Hair', '45 min · $40'),
            $o('trim', 'Trim', 'Hair', '30 min · $35'),
            $o('blowout', 'Blowout', 'Hair', '45 min · $45'),
            $o('color', 'Color', 'Color', '2 hr · $85'),
            $o('highlights', 'Highlights', 'Color', '2 hr 30 min · $140'),
            $o('balayage', 'Balayage', 'Color', '3 hr · $180'),
            $o('gloss', 'Gloss', 'Color', '45 min · $50'),
            $o('conditioning', 'Deep conditioning', 'Treatments', '30 min · $30'),
            $o('keratin', 'Keratin smoothing', 'Treatments', 'Not offered at Downtown', true),
            $o('beard', 'Beard trim', 'Grooming', '20 min · $25'),
            $o('brows', 'Brow shaping', 'Grooming', '15 min · $18'),
        ];
    }

    public static function stylists(): array
    {
        return [
            ['value' => 'any', 'label' => 'First available', 'description' => 'Whoever is free first'],
            ['value' => 'ana', 'label' => 'Ana Reyes', 'description' => 'Color specialist', 'avatar' => true],
            ['value' => 'leo', 'label' => 'Leo Park', 'description' => 'Cuts and fades', 'avatar' => true],
            ['value' => 'sam', 'label' => 'Sam Diaz', 'description' => 'Grooming', 'avatar' => true],
        ];
    }
}
