@php
    $variants = ['primary' => 'Confirm booking', 'secondary' => 'Reschedule', 'ghost' => 'Details', 'danger' => 'Cancel appointment'];
@endphp

<x-layout title="Gallery">
    <h1 class="page-title">Button gallery</h1>
    <p class="page-lead">Every variant and state. Hover, press and Tab through them: those states are real here, not simulated.</p>

    <div class="stack">
        <section class="card card--padded">
            <h2 class="section-title">Variants and states</h2>
            <div class="matrix">
                <span></span>
                <span class="matrix-h">small</span>
                <span class="matrix-h">medium</span>
                <span class="matrix-h">large</span>
                <span class="matrix-h">disabled</span>
                <span class="matrix-h">loading</span>

                @foreach ($variants as $variant => $label)
                    <span class="matrix-h">{{ $variant }}</span>
                    <x-ui.button :variant="$variant" size="small">{{ $label }}</x-ui.button>
                    <x-ui.button :variant="$variant">{{ $label }}</x-ui.button>
                    <x-ui.button :variant="$variant" size="large">{{ $label }}</x-ui.button>
                    <x-ui.button :variant="$variant" disabled>{{ $label }}</x-ui.button>
                    <x-ui.button :variant="$variant" loading>{{ $label }}</x-ui.button>
                @endforeach
            </div>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">With icons</h2>
            <div class="row">
                <x-ui.button size="small">
                    <x-slot:leading><x-icon.calendar /></x-slot:leading>
                    Reschedule
                </x-ui.button>
                <x-ui.button>
                    <x-slot:leading><x-icon.calendar /></x-slot:leading>
                    Reschedule
                </x-ui.button>
                <x-ui.button variant="primary">
                    <x-slot:leading><x-icon.plus /></x-slot:leading>
                    New appointment
                </x-ui.button>
                <x-ui.button>
                    Options
                    <x-slot:trailing><x-icon.chevron-down /></x-slot:trailing>
                </x-ui.button>
                <x-ui.button variant="danger">
                    <x-slot:leading><x-icon.trash /></x-slot:leading>
                    Delete
                </x-ui.button>
            </div>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">Icon buttons</h2>
            <div class="row">
                @foreach (['ghost', 'secondary', 'primary', 'danger'] as $variant)
                    <x-ui.icon-button :variant="$variant" size="small" aria-label="More options"><x-icon.dots /></x-ui.icon-button>
                    <x-ui.icon-button :variant="$variant" aria-label="More options"><x-icon.dots /></x-ui.icon-button>
                    <x-ui.icon-button :variant="$variant" size="large" aria-label="More options"><x-icon.dots /></x-ui.icon-button>
                @endforeach
            </div>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">Links that look like buttons</h2>
            <div class="row">
                <x-ui.button href="{{ route('example') }}" variant="primary">Go to the example</x-ui.button>
                <x-ui.button href="{{ route('playground') }}">Open playground</x-ui.button>
                <x-ui.button href="{{ route('playground') }}" disabled>Disabled link</x-ui.button>
            </div>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">Block, for mobile forms and dialogs</h2>
            <div style="max-width: 360px" class="stack">
                <x-ui.button variant="primary" size="large" block>Confirm booking</x-ui.button>
                <x-ui.button size="large" block>Back</x-ui.button>
            </div>
        </section>
    </div>
</x-layout>
