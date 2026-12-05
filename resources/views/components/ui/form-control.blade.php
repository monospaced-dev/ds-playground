{{--
    FormControl — label, input, hint and validation message as one unit.

    <x-ui.form-control label="Email" name="email" hint="We'll send the confirmation here.">
        <x-ui.text-input type="email" />
    </x-ui.form-control>

    Props:
      label     required, the visible label
      name      field name; also used for the id, old() input and the error lookup
      id        override the generated id
      hint      helper text under the input
      error     null = read from $errors (default), string = show this message, false = never
      optional  bool, shows an "Optional" tag next to the label
      required  bool, passed to the input; no visual marker (mark optional fields instead)
      disabled  bool, passed to the input

    The input inside reads name, id, hint, error, required and disabled from
    here with @aware, so you don't repeat them.
--}}
@props([
    'label',
    'name' => null,
    'id' => null,
    'hint' => null,
    'error' => null,
    'optional' => false,
    'required' => false,
    'disabled' => false,
])

@php
    $field = \App\Support\FormField::resolve($name, $id, $hint, $error, $errors ?? null);

    if (app()->isLocal() && $field['id'] === null) {
        throw new \InvalidArgumentException("x-ui.form-control [{$label}] needs a name or an id so the label can point at the input.");
    }
@endphp

<div {{ $attributes->class([
    'form-control',
    'form-control--invalid' => $field['invalid'],
    'form-control--disabled' => $disabled,
]) }}>
    <label class="form-control__label" for="{{ $field['id'] }}">
        <span>{{ $label }}</span>
        @if ($optional)
            <span class="form-control__optional">Optional</span>
        @endif
    </label>

    {{ $slot }}

    @if (filled($hint))
        <p class="form-control__hint" id="{{ $field['hintId'] }}">{{ $hint }}</p>
    @endif

    @if ($field['message'])
        <p class="form-control__error" id="{{ $field['errorId'] }}">
            <x-icon.alert-circle aria-hidden="true" />
            <span>{{ $field['message'] }}</span>
        </p>
    @endif
</div>
