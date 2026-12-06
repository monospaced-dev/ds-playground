{{--
    Toaster — the one region on the page where toasts appear. Put it once in the layout.

    From the server, flash a toast and it shows on the next page:
        return back()->with('toast', 'Settings saved');
        return back()->with('toast', ['message' => 'Booking cancelled', 'variant' => 'danger',
                                      'action' => ['label' => 'Undo', 'href' => route('...')]]);

    From JavaScript:
        toast('Link copied')
        toast({ message: 'Couldn't save', variant: 'danger', duration: 8000 })

    variant: success (default) | info | attention | danger
    Danger toasts stay twice as long. Toasts pause while hovered or focused.
--}}
@php
    $flash = session('toast');
    $initial = [];
    if (is_string($flash)) {
        $initial[] = ['message' => $flash];
    } elseif (is_array($flash) && isset($flash['message'])) {
        $initial[] = $flash;
    } elseif (is_array($flash)) {
        $initial = array_values(array_filter($flash, fn ($t) => is_array($t) && isset($t['message'])));
    }
@endphp

{{-- polite: announced after whatever the screen reader is saying, never interrupting --}}
<ol class="toaster" id="toaster" aria-live="polite" aria-label="Notifications" tabindex="-1"></ol>

{{-- Markup the script clones for each toast, so styles live in one place --}}
<template id="toast-template">
    <li class="toast" role="status">
        <span class="toast__icon" aria-hidden="true"></span>
        <p class="toast__message"></p>
        <x-ui.button variant="ghost" size="small" class="toast__action" hidden>Action</x-ui.button>
        <x-ui.icon-button variant="ghost" size="small" aria-label="Dismiss notification" class="toast__close"><x-icon.x /></x-ui.icon-button>
        <span class="toast__timer" aria-hidden="true"></span>
    </li>
</template>

<template id="toast-icons">
    <span data-variant="success"><x-icon.check-circle /></span>
    <span data-variant="info"><x-icon.info /></span>
    <span data-variant="attention"><x-icon.alert-triangle /></span>
    <span data-variant="danger"><x-icon.alert-circle /></span>
</template>

@if ($initial)
    <script type="application/json" id="toast-initial">@json($initial)</script>
@endif
