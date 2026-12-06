{{--
    MenuItem — one action in an x-ui.menu. A link when it has href, otherwise a button.
    Any other attribute goes on the element: onclick, form/type="submit",
    command/commandfor to open a dialog, wire:click...

    Props:
      href      navigate instead of act
      hint      right-aligned detail, e.g. a keyboard shortcut
      danger    bool, red text for destructive actions
      disabled  bool, stays focusable (screen readers can still find it) but does nothing

    Slots:
      default  the label
      icon     16px icon before the label
--}}
@props([
    'href' => null,
    'hint' => null,
    'danger' => false,
    'disabled' => false,
])

@php
    $classes = ['menu__item', 'menu__item--danger' => $danger];
@endphp

@if ($href && ! $disabled)
    <a href="{{ $href }}" role="menuitem" tabindex="-1" {{ $attributes->class($classes) }}>
@else
    <button type="{{ $attributes->get('type', 'button') }}" role="menuitem" tabindex="-1"
        @if ($disabled) aria-disabled="true" @endif
        {{ $attributes->except('type')->class($classes) }}>
@endif
        @isset($icon)
            <span class="menu__icon" aria-hidden="true">{{ $icon }}</span>
        @endisset
        <span class="menu__label">{{ $slot }}</span>
        @if (filled($hint))
            <span class="menu__hint" aria-hidden="true">{{ $hint }}</span>
        @endif
@if ($href && ! $disabled)
    </a>
@else
    </button>
@endif
