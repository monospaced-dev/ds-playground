{{--
    TextInput — single-line input. Use inside x-ui.form-control, or on its own
    with an aria-label (search boxes in toolbars, for example).

    Props:
      type   text | email | password | search | tel | url | number | date | time ... (default text)
      size   small | medium | large (default medium; use large on mobile forms)
      value  initial value; falls back to old() input, except for passwords

    Slots:
      leading   icon before the text
      trailing  icon or short text after it (units, a clear button)

    Any other attribute (placeholder, autocomplete, inputmode, min, max...) goes on the <input>.
--}}
@aware([
    'name' => null,
    'id' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
])
@props([
    'type' => 'text',
    'size' => 'medium',
    'value' => null,
])

@php
    // Attributes set directly on this input win over the ones from form-control.
    // (Blade unsets an @aware variable when an attribute of the same name is passed,
    // hence the ?? fallbacks.)
    $name = $attributes->get('name', $name ?? null);
    $id = $attributes->get('id', $id ?? null);
    $required = $attributes->has('required') ? (bool) $attributes->get('required') : ($required ?? false);
    $disabled = $attributes->has('disabled') ? (bool) $attributes->get('disabled') : ($disabled ?? false);
    $hint = $attributes->get('hint', $hint ?? null);
    $error = $attributes->get('error', $error ?? null);

    $field = \App\Support\FormField::resolve($name, $id, $hint, $error, $errors ?? null);

    // After a failed validation, show what the user typed
    if ($field['key'] !== null && $type !== 'password') {
        $value = old($field['key'], $value);
    }
@endphp

<span {{ $attributes->only(['class', 'style'])->class([
    'text-input',
    "text-input--{$size}",
    'text-input--invalid' => $field['invalid'],
    'text-input--disabled' => $disabled,
]) }}>
    @isset($leading)
        <span class="text-input__visual" aria-hidden="true">{{ $leading }}</span>
    @endisset

    <input
        type="{{ $type }}"
        class="text-input__field"
        @if ($field['id']) id="{{ $field['id'] }}" @endif
        @if ($name) name="{{ $name }}" @endif
        @if ($value !== null) value="{{ $value }}" @endif
        @if ($field['describedBy']) aria-describedby="{{ $field['describedBy'] }}" @endif
        @if ($field['invalid']) aria-invalid="true" @endif
        @if ($required) required @endif
        @if ($disabled) disabled @endif
        {{ $attributes->except(['class', 'style', 'hint', 'error', 'name', 'id', 'value', 'required', 'disabled']) }}
    >

    @isset($trailing)
        <span class="text-input__visual text-input__visual--trailing">{{ $trailing }}</span>
    @endisset
</span>
