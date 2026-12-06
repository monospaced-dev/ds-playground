{{--
    AvatarStack — overlapping avatars for "who's involved", with a +N for the rest.

    <x-ui.avatar-stack :names="['Ana Reyes', 'Leo Park', 'Sam Diaz', 'Jo Kim']" max="3" size="small" />

    Props:
      names  list of names (or ['name' => ..., 'src' => ...] arrays)
      max    how many to show before "+N" (default 4)
      size   passed to each avatar
--}}
@props([
    'names' => [],
    'max' => 4,
    'size' => 'medium',
])

@php
    $people = collect($names)->map(fn ($p) => is_array($p) ? $p : ['name' => $p]);
    $shown = $people->take((int) $max);
    $rest = $people->count() - $shown->count();
@endphp

<span {{ $attributes->class(['avatar-stack']) }} role="group" aria-label="{{ $people->pluck('name')->join(', ', ' and ') }}">
    @foreach ($shown as $person)
        <x-ui.avatar :name="$person['name']" :src="$person['src'] ?? null" :size="$size" decorative />
    @endforeach
    @if ($rest > 0)
        <span class="avatar avatar--{{ $size }} avatar-stack__more" aria-hidden="true">+{{ $rest }}</span>
    @endif
</span>
