{{--
    Banner — a message that belongs to the page: something the person should know
    while they're here (a deposit is due, a sync failed, a feature changed).

    <x-ui.banner variant="attention" title="Deposit due">
        Pay the $20 deposit by Thursday to keep this booking.
        <x-slot:actions>
            <x-ui.button size="small" variant="primary">Pay deposit</x-ui.button>
        </x-slot:actions>
    </x-ui.banner>

    Props:
      variant      info (default) | success | attention | danger
      title        optional bold first line
      dismissible  bool, shows a close button
      dismiss-key  remember the dismissal in this browser (localStorage) under this key
      full         bool, full-width strip with no rounded corners (top of a page or card)

    Slots:
      default  the message
      actions  buttons under the message
      icon     replace the variant's icon
--}}
@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
    'dismissKey' => null,
    'full' => false,
])

@php
    $icons = [
        'info' => 'icon.info',
        'success' => 'icon.check-circle',
        'attention' => 'icon.alert-triangle',
        'danger' => 'icon.alert-circle',
    ];
    if (app()->isLocal()) {
        throw_unless(isset($icons[$variant]), \InvalidArgumentException::class, "x-ui.banner: unknown variant [{$variant}].");
    }
    // danger and attention interrupt screen readers; info and success wait their turn
    $role = in_array($variant, ['danger', 'attention'], true) ? 'alert' : 'status';
@endphp

<div
    {{ $attributes->class(['banner', "banner--{$variant}", 'banner--full' => $full]) }}
    role="{{ $role }}"
    @if ($dismissKey) data-dismiss-key="{{ $dismissKey }}" @endif
>
    <span class="banner__icon" aria-hidden="true">
        @isset($icon)
            {{ $icon }}
        @else
            <x-dynamic-component :component="$icons[$variant] ?? 'icon.info'" />
        @endisset
    </span>

    <div class="banner__body">
        @if (filled($title))
            <p class="banner__title">{{ $title }}</p>
        @endif
        <p class="banner__message">{{ $slot }}</p>
        @isset($actions)
            <div class="banner__actions">{{ $actions }}</div>
        @endisset
    </div>

    @if ($dismissible || $dismissKey)
        <x-ui.icon-button variant="ghost" size="small" aria-label="Dismiss" class="banner__dismiss" data-dismiss="banner">
            <x-icon.x />
        </x-ui.icon-button>
    @endif
</div>
