{{--
    Select — native <select>, styled to match TextInput.
    Native on purpose: it gets the OS picker on phones and full keyboard support for free.

    <x-ui.select :options="['haircut' => 'Haircut', 'color' => 'Color']" placeholder="Choose a service" />
    <x-ui.select> <option>...</option> </x-ui.select>   (slot, for optgroups etc.)

    Props:
      options      array of value => label, or a plain list where value = label
      value        selected value; falls back to old() input
      placeholder  first, unselectable option shown when nothing is chosen
      size         small | medium | large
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
    'options' => null,
    'value' => null,
    'placeholder' => null,
    'size' => 'medium',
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

    $selected = $field['key'] !== null ? old($field['key'], $value) : $value;

    if (is_array($options) && array_is_list($options)) {
        $options = array_combine($options, $options);
    }
@endphp

<span {{ $attributes->only(['class', 'style'])->class([
    'text-input',
    'select',
    "text-input--{$size}",
    'text-input--invalid' => $field['invalid'],
    'text-input--disabled' => $disabled,
]) }}>
    <select
        class="text-input__field select__field"
        @if ($field['id']) id="{{ $field['id'] }}" @endif
        @if ($name) name="{{ $name }}" @endif
        @if ($field['describedBy']) aria-describedby="{{ $field['describedBy'] }}" @endif
        @if ($field['invalid']) aria-invalid="true" @endif
        @if ($required) required @endif
        @if ($disabled) disabled @endif
        {{ $attributes->except(['class', 'style', 'hint', 'error', 'name', 'id', 'required', 'disabled']) }}
    >
        @if ($placeholder)
            <option value="" disabled @selected(blank($selected))>{{ $placeholder }}</option>
        @endif

        @if (is_array($options))
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $selected === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>

    <span class="select__chevron" aria-hidden="true"><x-icon.chevron-down /></span>
</span>
