{{--
    Dialog — a modal window on the native <dialog> element, opened with showModal().
    The browser traps focus, closes on Escape, restores focus when it closes,
    and puts it in the top layer above everything else.

    Open it from any button with the Invoker Commands attributes (ds.js fills in
    for browsers that don't have them yet):

        <x-ui.button command="show-modal" commandfor="cancel-booking">Cancel booking</x-ui.button>

        <x-ui.dialog id="cancel-booking" title="Cancel this appointment?" tone="danger"
                     description="Ana will be notified and the time goes back on the calendar.">
            <x-slot:footer>
                <x-ui.button command="close" commandfor="cancel-booking">Keep it</x-ui.button>
                <x-ui.button variant="danger" type="submit" form="cancel-form">Cancel appointment</x-ui.button>
            </x-slot:footer>
        </x-ui.dialog>

    Props:
      id           required, what buttons point at with commandfor
      title        required, the heading (also names the dialog for screen readers)
      description  optional line under the title
      size         small (400) | medium (480, default) | large (640)
      tone         default | danger (adds a warning icon; pair with a danger button)
      dismissible  default true: close button, Escape and clicking outside all close it.
                   Set false for steps that must be answered, then the footer is the only way out
      open         bool, open as soon as the page loads (e.g. to show validation errors)

    Slots:
      default  the body; scrolls if it's tall
      footer   actions, right-aligned; secondary first, primary last
--}}
@props([
    'id',
    'title',
    'description' => null,
    'size' => 'medium',
    'tone' => 'default',
    'dismissible' => true,
    'open' => false,
])

<dialog
    id="{{ $id }}"
    {{ $attributes->class(['dialog', "dialog--{$size}", "dialog--{$tone}"]) }}
    aria-labelledby="{{ $id }}-title"
    @if (filled($description)) aria-describedby="{{ $id }}-description" @endif
    closedby="{{ $dismissible ? 'any' : 'none' }}"
    @if ($open) data-open @endif
>
    <header class="dialog__header">
        @if ($tone === 'danger')
            <span class="dialog__icon" aria-hidden="true"><x-icon.alert-triangle /></span>
        @endif
        <div class="dialog__titles">
            <h2 class="dialog__title" id="{{ $id }}-title">{{ $title }}</h2>
            @if (filled($description))
                <p class="dialog__description" id="{{ $id }}-description">{{ $description }}</p>
            @endif
        </div>
        @if ($dismissible)
            <x-ui.icon-button variant="ghost" size="small" aria-label="Close" class="dialog__close"
                command="close" commandfor="{{ $id }}"><x-icon.x /></x-ui.icon-button>
        @endif
    </header>

    @if (trim($slot) !== '')
        <div class="dialog__body">{{ $slot }}</div>
    @endif

    @isset($footer)
        <footer class="dialog__footer">{{ $footer }}</footer>
    @endisset
</dialog>
