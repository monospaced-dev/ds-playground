{{--
    Button — see docs/button.md

    Props:
      variant  primary | secondary | ghost | danger   (default: secondary)
      size     small | medium | large                 (default: medium)
      type     button | submit | reset                (default: button; ignored for links)
      href     render as <a> instead of <button>
      loading  bool — shows spinner, keeps width, blocks submit
      disabled bool
      block    bool — full width

    Slots:
      leading   icon before the label
      trailing  icon after the label
--}}
@props([
    'variant' => 'secondary',
    'size' => 'medium',
    'type' => 'button',
    'href' => null,
    'loading' => false,
    'disabled' => false,
    'block' => false,
])

@php
    $variants = ['primary', 'secondary', 'ghost', 'danger'];
    $sizes = ['small', 'medium', 'large'];

    if (app()->isLocal()) {
        throw_unless(in_array($variant, $variants, true), \InvalidArgumentException::class, "x-ui.button: unknown variant [{$variant}].");
        throw_unless(in_array($size, $sizes, true), \InvalidArgumentException::class, "x-ui.button: unknown size [{$size}].");
    }

    $isLink = filled($href);
    $inactive = $disabled || $loading;

    $classes = \Illuminate\Support\Arr::toCssClasses([
        'btn',
        "btn--{$variant}",
        "btn--{$size}",
        'btn--block' => $block,
    ]);
@endphp

@if ($isLink)
    <a
        {{ $attributes->class($classes) }}
        @unless ($inactive) href="{{ $href }}" @endunless
        @if ($inactive) aria-disabled="true" role="link" tabindex="-1" @endif
        @if ($loading) aria-busy="true" @endif
    >
@else
    <button
        type="{{ $type }}"
        {{ $attributes->class($classes) }}
        @if ($inactive) disabled @endif
        @if ($loading) aria-busy="true" aria-disabled="true" @endif
    >
@endif
        <span class="btn__content">
            @isset($leading)
                <span class="btn__visual" aria-hidden="true">{{ $leading }}</span>
            @endisset
            <span class="btn__label">{{ $slot }}</span>
            @isset($trailing)
                <span class="btn__visual" aria-hidden="true">{{ $trailing }}</span>
            @endisset
        </span>

        @if ($loading)
            <span class="btn__spinner" aria-hidden="true">
                <x-ui.spinner />
            </span>
        @endif
@if ($isLink)
    </a>
@else
    </button>
@endif
