<x-layout title="Example">
    <h1 class="page-title">Book an appointment</h1>
    <p class="page-lead">A small real flow built only from design system components. Submit it empty to see validation, then fill it in: the button switches to its loading state while the server works.</p>

    <div class="example">
        <div class="card card-pad">
            @if (session('status'))
                <div class="banner" role="status" style="margin-bottom: var(--space-5)">
                    <x-icon.check />
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('example.store') }}" class="form" data-loading-on-submit novalidate>
                @csrf

                <x-ui.form-control label="Client name" name="name">
                    <x-ui.text-input autocomplete="name" placeholder="Maria Lopez" />
                </x-ui.form-control>

                <div class="form-row">
                    <x-ui.form-control label="Email" name="email" hint="The confirmation goes here.">
                        <x-ui.text-input type="email" autocomplete="email" placeholder="maria@example.com">
                            <x-slot:leading><x-icon.mail /></x-slot:leading>
                        </x-ui.text-input>
                    </x-ui.form-control>

                    <x-ui.form-control label="Phone" name="phone" optional>
                        <x-ui.text-input type="tel" autocomplete="tel" placeholder="(210) 555-0142">
                            <x-slot:leading><x-icon.phone /></x-slot:leading>
                        </x-ui.text-input>
                    </x-ui.form-control>
                </div>

                <div class="form-row">
                    <x-ui.form-control label="Service" name="service">
                        <x-ui.select placeholder="Choose a service" :options="['Haircut', 'Color', 'Blowout', 'Consultation']" />
                    </x-ui.form-control>

                    <x-ui.form-control label="Date" name="date">
                        <x-ui.text-input type="date" :value="now()->addDay()->toDateString()" :min="now()->toDateString()" />
                    </x-ui.form-control>
                </div>

                <x-ui.form-control label="Notes" name="notes" hint="Anything the stylist should know." optional>
                    <x-ui.textarea rows="3" maxlength="500" />
                </x-ui.form-control>

                <div class="form-footer">
                    <x-ui.button href="{{ route('example') }}" variant="ghost">Clear</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Confirm booking</x-ui.button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
