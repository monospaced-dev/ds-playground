{{--
    Avatar — a person (circle) or a thing (square): photo, or initials on a tint.

    <x-ui.avatar name="Maria Lopez" />
    <x-ui.avatar name="Ana Reyes" src="/img/ana.jpg" size="large" status="available" />
    <x-ui.avatar name="Downtown Studio" square />

    Props:
      name    required; gives the initials, the tint, and the accessible name
      src     photo URL; falls back to initials if it fails to load
      size    xsmall (20) | small (24) | medium (32, default) | large (40) | xlarge (56)
      square  bool, rounded square for businesses, teams, places
      status  available | busy | away | offline: a dot in the corner
      decorative  bool, hide from screen readers when the name is already written next to it
--}}
@props([
    'name',
    'src' => null,
    'size' => 'medium',
    'square' => false,
    'status' => null,
    'decorative' => false,
])

@php
    $words = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY);
    $initials = mb_strtoupper(
        count($words) > 1
            ? mb_substr($words[0], 0, 1).mb_substr(end($words), 0, 1)
            : mb_substr($words[0] ?? '?', 0, 2)
    );
    // Same name, same color, on every page
    $tint = crc32(mb_strtolower($name)) % 6;
    $label = $status ? "{$name}, {$status}" : $name;
@endphp

<span
    {{ $attributes->class([
        'avatar',
        "avatar--{$size}",
        "avatar--tint-{$tint}",
        'avatar--square' => $square,
    ]) }}
    @if ($decorative) aria-hidden="true" @else role="img" aria-label="{{ $label }}" @endif
>
    <span aria-hidden="true">{{ $initials }}</span>
    @if ($src)
        <img class="avatar__img" src="{{ $src }}" alt="" loading="lazy" decoding="async" onerror="this.remove()">
    @endif
    @if ($status)
        <span class="avatar__status avatar__status--{{ $status }}" aria-hidden="true"></span>
    @endif
</span>
