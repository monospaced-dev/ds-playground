{{--
    Internal: the shared implementation behind x-ui.checkbox, x-ui.radio and x-ui.toggle.
    Use those three instead of this one.

    Two modes:
      On its own   pass name (and value for radios). Shows its own hint and error.
      In a group   leave name off; it comes from x-ui.choice-group via @aware.
                   The group shows the hint and error for the whole set.
--}}
@aware([
    'name' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'selected' => null,
])
@props([
    'kind' => 'checkbox',      // checkbox | radio | toggle
    'label' => null,
    'hint' => null,
    'aside' => null,           // right-aligned detail, e.g. "$45 · 60 min"
    'value' => null,
    'checked' => null,
    'card' => false,
    'align' => 'start',        // start | end (control after the text, for settings rows)
    'indeterminate' => false,
])

@php
    // Blade unsets an @aware variable when an attribute with the same name is
    // passed directly, so every one needs a fallback.
    $inGroup = ! $attributes->has('name') && filled($name ?? null);
    $name = $attributes->get('name', $name ?? null);
    $error = $attributes->get('error', $error ?? null);
    $selected ??= null;
    $disabled = $attributes->has('disabled') ? (bool) $attributes->get('disabled') : ($disabled ?? false);
    $required = $attributes->has('required') ? (bool) $attributes->get('required') : ($required ?? false);

    $value ??= $kind === 'radio' ? null : '1';
    $field = \App\Support\FormField::resolve($name, null, null, $error, $errors ?? null);
    $key = $field['key'];

    // Checkbox and toggle groups submit an array
    $multiple = $kind !== 'radio';
    $inputName = $name;
    if ($inGroup && $multiple && $name && ! str_ends_with($name, '[]')) {
        $inputName = $name.'[]';
    }

    // Checked state: after a failed submit, what the user picked wins
    $hasOld = request()->hasSession() && request()->session()->hasOldInput();
    if ($inGroup) {
        if ($multiple) {
            $current = $hasOld ? old($key, []) : $selected;
            $isChecked = in_array((string) $value, array_map('strval', (array) $current), true);
        } else {
            $current = $hasOld ? old($key) : $selected;
            $isChecked = is_scalar($current) && (string) $current === (string) $value;
        }
    } elseif ($hasOld && $key !== null) {
        $isChecked = $kind === 'radio'
            ? (string) old($key) === (string) $value
            : filled(old($key));
    } else {
        $isChecked = (bool) $checked;
    }

    // Ids: groups get one per option, standalone uses the field id
    $id = $attributes->get('id')
        ?? ($inGroup
            ? $field['id'].'-'.(\Illuminate\Support\Str::slug((string) $value) ?: md5((string) $value))
            : $field['id']);
    $id ??= 'choice-'.\Illuminate\Support\Str::random(6);

    $labelId = "{$id}-label";
    $hintId = filled($hint) ? "{$id}-hint" : null;
    $message = $inGroup ? null : $field['message'];
    $errorId = $message ? "{$id}-error" : null;
    $describedBy = trim("{$hintId} {$errorId}") ?: null;
    $invalid = $field['invalid'];

    $inputType = $kind === 'radio' ? 'radio' : 'checkbox';
@endphp

<label {{ $attributes->only(['class', 'style'])->class([
    'choice',
    "choice--{$kind}",
    'choice--card' => $card,
    'choice--end' => $align === 'end',
    'choice--disabled' => $disabled,
]) }}>
    <input
        type="{{ $inputType }}"
        class="{{ $kind }}"
        id="{{ $id }}"
        @if ($inputName) name="{{ $inputName }}" @endif
        value="{{ $value }}"
        aria-labelledby="{{ $labelId }}"
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($invalid) aria-invalid="true" @endif
        @if ($kind === 'toggle') role="switch" @endif
        @if ($isChecked) checked @endif
        @if ($indeterminate) data-indeterminate @endif
        @if ($required && ! ($inGroup && $multiple)) required @endif
        @if ($disabled) disabled @endif
        {{ $attributes->except(['class', 'style', 'name', 'id', 'value', 'checked', 'required', 'disabled', 'error']) }}
    >
    <span class="choice__text">
        <span class="choice__label" id="{{ $labelId }}">{{ $label ?? $slot }}</span>
        @if (filled($hint))
            <span class="choice__hint" id="{{ $hintId }}">{{ $hint }}</span>
        @endif
        @if ($message)
            <span class="choice__error" id="{{ $errorId }}">
                <x-icon.alert-circle aria-hidden="true" />
                <span>{{ $message }}</span>
            </span>
        @endif
    </span>
    @if (filled($aside))
        <span class="choice__aside">{{ $aside }}</span>
    @endif
</label>
