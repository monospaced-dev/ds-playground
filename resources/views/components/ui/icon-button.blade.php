{{--
    IconButton — square button with only an icon. aria-label is required.

    Props: variant, size, type, href, loading, disabled (same as x-ui.button)
    Slot:  the icon
--}}
@props([
    'variant' => 'secondary',
    'size' => 'medium',
    'type' => 'button',
    'href' => null,
    'loading' => false,
    'disabled' => false,
])

@php
    if (app()->isLocal() && blank($attributes->get('aria-label'))) {
        throw new \InvalidArgumentException('x-ui.icon-button needs an aria-label so screen readers can name it.');
    }
@endphp

<x-ui.button
    :variant="$variant"
    :size="$size"
    :type="$type"
    :href="$href"
    :loading="$loading"
    :disabled="$disabled"
    {{ $attributes->class('btn--iconOnly') }}
    title="{{ $attributes->get('aria-label') }}"
>
    <span class="btn__visual" aria-hidden="true">{{ $slot }}</span>
</x-ui.button>
