{{--
    ChoiceGroup — a set of checkboxes, radios or toggles with one label (a real
    <fieldset> and <legend>), one hint and one validation message.

    <x-ui.choice-group label="Stylist" name="stylist" layout="cards" :selected="$booking->stylist">
        <x-ui.radio value="ana" label="Ana" hint="Color specialist" />
        <x-ui.radio value="leo" label="Leo" hint="Cuts and fades" />
    </x-ui.choice-group>

    Props:
      label     required, becomes the <legend>
      name      shared by every option; checkbox groups submit name[] automatically
      selected  value (radios) or array of values (checkboxes) checked by default; old() input wins
      hint      one line under the legend
      error     null = read from $errors (default), string = this message, false = never
      optional  shows an "Optional" tag
      required  radios: one must be picked
      disabled  disables every option (native fieldset behavior)
      layout    stack (default) | inline | cards | list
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
    'selected' => null,
    'layout' => 'stack',
])

@php
    $field = \App\Support\FormField::resolve($name, $id, $hint, $error, $errors ?? null);
@endphp

<fieldset
    {{ $attributes->class([
        'choice-group',
        "choice-group--{$layout}",
        'choice-group--invalid' => $field['invalid'],
    ]) }}
    @if ($field['id']) id="{{ $field['id'] }}" @endif
    @if ($field['describedBy']) aria-describedby="{{ $field['describedBy'] }}" @endif
    @if ($disabled) disabled @endif
>
    <legend class="choice-group__legend">
        <span>{{ $label }}</span>
        @if ($optional)
            <span class="form-control__optional">Optional</span>
        @endif
    </legend>

    @if (filled($hint))
        <p class="form-control__hint" id="{{ $field['hintId'] }}">{{ $hint }}</p>
    @endif

    <div class="choice-group__items">
        {{ $slot }}
    </div>

    @if ($field['message'])
        <p class="form-control__error" id="{{ $field['errorId'] }}" role="alert">
            <x-icon.alert-circle aria-hidden="true" />
            <span>{{ $field['message'] }}</span>
        </p>
    @endif
</fieldset>
