{{--
    Textarea — multi-line input. Grows with its content in browsers that
    support field-sizing (Chrome, Edge, Safari 26+); elsewhere it's resizable.

    Props:
      rows   minimum visible lines (default 3)
      value  initial text; falls back to old() input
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
    'rows' => 3,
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

    if ($field['key'] !== null) {
        $value = old($field['key'], $value);
    }
@endphp

<span {{ $attributes->only(['class', 'style'])->merge(['style' => '--textarea-rows: '.(int) $rows])->class([
    'text-input',
    'text-input--multiline',
    'text-input--invalid' => $field['invalid'],
    'text-input--disabled' => $disabled,
]) }}>
    <textarea
        class="text-input__field"
        rows="{{ (int) $rows }}"
        @if ($field['id']) id="{{ $field['id'] }}" @endif
        @if ($name) name="{{ $name }}" @endif
        @if ($field['describedBy']) aria-describedby="{{ $field['describedBy'] }}" @endif
        @if ($field['invalid']) aria-invalid="true" @endif
        @if ($required) required @endif
        @if ($disabled) disabled @endif
        {{ $attributes->except(['class', 'style', 'hint', 'error', 'name', 'id', 'required', 'disabled']) }}
    >{{ $value }}</textarea>
</span>
