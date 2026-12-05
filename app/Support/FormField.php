<?php

namespace App\Support;

use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

/**
 * Works out the ids and validation state a form field needs.
 *
 * Used by x-ui.form-control and by the inputs inside it (x-ui.text-input,
 * x-ui.select, x-ui.textarea). Both sides call this with the same values,
 * so the label's "for", the input's "id" and "aria-describedby", and the
 * hint/error ids always agree without passing them around by hand.
 */
final class FormField
{
    /**
     * @param  string|bool|null  $error  null = read from the validation errors,
     *                                    string = show this message,
     *                                    false = never show an error
     * @return array{id: ?string, key: ?string, hintId: ?string, errorId: ?string, message: ?string, describedBy: ?string, invalid: bool}
     */
    public static function resolve(
        ?string $name,
        ?string $id,
        ?string $hint,
        string|bool|null $error,
        ViewErrorBag|MessageBag|null $errors = null,
    ): array {
        // "contact[email]" is "contact.email" in the error bag and old() input
        $key = $name !== null && $name !== ''
            ? trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.')
            : null;

        $id = $id ?: ($key !== null ? str_replace('.', '-', $key) : null);

        $message = match (true) {
            $error === false, $error === true => null,
            is_string($error) && $error !== '' => $error,
            $key !== null && $errors !== null => $errors->first($key) ?: null,
            default => null,
        };

        $hintId = $id && filled($hint) ? "{$id}-hint" : null;
        $errorId = $id && $message ? "{$id}-error" : null;

        return [
            'id' => $id,
            'key' => $key,
            'hintId' => $hintId,
            'errorId' => $errorId,
            'message' => $message,
            'describedBy' => trim("{$hintId} {$errorId}") ?: null,
            'invalid' => $message !== null,
        ];
    }
}
