<?php

namespace App\Support;

use Monospaced\DesignSystem\Status;

/**
 * The salon's booking statuses. They live in config/design-system.php, where the design
 * system's <x-ui.status> reads them; this is a shortcut for the playground's own code.
 */
final class BookingStatus
{
    /** key => [label, tone, shape, ended, description] */
    public static function all(): array
    {
        return Status::all();
    }

    public static function label(string $key): string
    {
        return Status::label($key);
    }

    public static function tone(string $key): string
    {
        return Status::tone($key);
    }
}
