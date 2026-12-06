{{--
    Th — a column header. With `sort`, it becomes a link that sorts the table on the
    server through the query string (?sort=price&dir=desc) and sets aria-sort.

    <x-ui.th sort="when">When</x-ui.th>
    <x-ui.th sort="price" numeric>Price</x-ui.th>
    <x-ui.th shrink><span class="sr-only">Actions</span></x-ui.th>

    Props:
      sort     the key this column sorts by; leave off for a plain header
      numeric  right-align (pair with is-numeric on the cells)
      shrink   as narrow as its content
      default  bool, this column is the sort when the URL has none
      dir      the direction the default sort uses (asc | desc)

    Reads the current sort from request('sort') and request('dir').
--}}
@props([
    'sort' => null,
    'numeric' => false,
    'shrink' => false,
    'default' => false,
    'dir' => 'asc',
])

@php
    $current = request('sort') ?? ($default ? $sort : null);
    $currentDir = request('sort') ? (request('dir') === 'desc' ? 'desc' : 'asc') : $dir;
    $active = $sort && $current === $sort;
    $ariaSort = $active ? ($currentDir === 'asc' ? 'ascending' : 'descending') : ($sort ? 'none' : null);
    $nextDir = $active && $currentDir === 'asc' ? 'desc' : 'asc';
    $href = $sort ? request()->fullUrlWithQuery(['sort' => $sort, 'dir' => $nextDir, 'page' => null]) : null;
@endphp

<th scope="col" {{ $attributes->class(['is-numeric' => $numeric, 'is-shrink' => $shrink]) }} @if ($ariaSort) aria-sort="{{ $ariaSort }}" @endif>
    @if ($sort)
        <a class="th-sort" href="{{ $href }}">
            <span>{{ $slot }}</span>
            <svg class="th-sort__icon" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                @if (! $active)
                    <path d="M3.5 4.5 6 2l2.5 2.5M3.5 7.5 6 10l2.5-2.5" />
                @elseif ($currentDir === 'asc')
                    <path d="M3 7.5 6 4.5l3 3" />
                @else
                    <path d="M3 4.5 6 7.5l3-3" />
                @endif
            </svg>
        </a>
    @else
        {{ $slot }}
    @endif
</th>
