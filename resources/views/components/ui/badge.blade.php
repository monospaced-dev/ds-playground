{{--
    Badge — a short status or label: "Confirmed", "Pending", "New", "3".

    <x-ui.badge variant="success" dot>Confirmed</x-ui.badge>

    Props:
      variant  neutral (default) | primary | success | attention | danger | info
      dot      bool, a small colored dot before the text (status reads faster)
      size     medium (default, 20px) | large (24px)
      solid    bool, filled with the primary color; for one thing that must stand out

    Keep it to one or two words. Color is never the only signal: the word says it too.
--}}
@props([
    'variant' => 'neutral',
    'dot' => false,
    'size' => 'medium',
    'solid' => false,
])

<span {{ $attributes->class([
    'badge',
    "badge--{$variant}" => $variant !== 'neutral',
    'badge--large' => $size === 'large',
    'badge--solid' => $solid,
]) }}>
    @if ($dot)
        <span class="badge__dot" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
