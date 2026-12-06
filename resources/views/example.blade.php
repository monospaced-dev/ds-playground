<x-layout title="Example">
    <h1 class="page-title">Book an appointment</h1>
    <p class="page-lead">A small real flow built only from design system components. Submit it empty to see validation, then fill it in: the button switches to its loading state while the server works.</p>

    <div class="example">
        <div class="card card--padded">
            @if (session('status'))
                <x-ui.banner variant="success" title="You're booked" dismissible style="margin-bottom: var(--space-5)">
                    {{ session('status') }}
                </x-ui.banner>
            @else
                <x-ui.banner dismiss-key="deposit-policy" style="margin-bottom: var(--space-5)">
                    A $20 deposit holds your spot. It comes off the final price.
                </x-ui.banner>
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

                <x-ui.choice-group label="Stylist" name="stylist" layout="cards">
                    <x-ui.radio card value="Ana" label="Ana Reyes" hint="Color specialist" aside="From $65" />
                    <x-ui.radio card value="Leo" label="Leo Park" hint="Cuts and fades" aside="From $40" />
                    <x-ui.radio card value="First available" label="First available" hint="Soonest opening" />
                </x-ui.choice-group>

                <x-ui.choice-group label="Add-ons" name="addons" optional layout="inline">
                    <x-ui.checkbox value="Deep conditioning" label="Deep conditioning" />
                    <x-ui.checkbox value="Gloss" label="Gloss" />
                    <x-ui.checkbox value="Blowout finish" label="Blowout finish" />
                </x-ui.choice-group>

                <x-ui.form-control label="Notes" name="notes" hint="Anything the stylist should know." optional>
                    <x-ui.textarea rows="3" maxlength="500" />
                </x-ui.form-control>

                <x-ui.toggle name="reminders" label="Text me a reminder the day before" checked />

                <x-ui.checkbox name="policy" label="I agree to the 24-hour cancellation policy" />

                <div class="form-footer">
                    <x-ui.button href="{{ route('example') }}" variant="ghost">Clear</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Confirm booking</x-ui.button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
