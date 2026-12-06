<x-layout title="Choices">
    <h1 class="page-title">Checkbox, radio and toggle</h1>
    <p class="page-lead">The real native inputs, restyled, so keyboard, forms and screen readers work with no JavaScript. Groups are a fieldset with a legend, and share one hint and one error. Click, Tab and Space through everything here.</p>

    <div class="stack">
        <section class="card card--padded">
            <h2 class="section-title">Checkbox</h2>
            <div class="gallery-grid">
                <div class="stack" style="gap: var(--space-3)">
                    <p class="eyebrow">States</p>
                    <x-ui.checkbox name="c_rest" label="Unchecked" />
                    <x-ui.checkbox name="c_checked" label="Checked" checked />
                    <x-ui.checkbox name="c_mixed" label="Some selected" indeterminate />
                    <x-ui.checkbox name="c_disabled" label="Disabled" disabled />
                    <x-ui.checkbox name="c_disabled_on" label="Disabled and checked" checked disabled />
                </div>

                <div class="stack" style="gap: var(--space-3)">
                    <p class="eyebrow">With a hint or error</p>
                    <x-ui.checkbox name="c_hint" label="Send a confirmation email" hint="Goes to the address on file." checked />
                    <x-ui.checkbox name="c_terms" label="I agree to the cancellation policy" error="Accept the policy to book." />
                </div>

                <x-ui.choice-group label="Add-ons" name="c_addons" hint="Pick any." :selected="['treatment']">
                    <x-ui.checkbox value="treatment" label="Deep conditioning" aside="+$25" />
                    <x-ui.checkbox value="gloss" label="Gloss" aside="+$30" />
                    <x-ui.checkbox value="trim" label="Bang trim" aside="+$10" />
                </x-ui.choice-group>
            </div>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">Radio</h2>
            <div class="gallery-grid">
                <x-ui.choice-group label="Visit type" name="r_visit" selected="in_person">
                    <x-ui.radio value="in_person" label="In the salon" />
                    <x-ui.radio value="consult" label="Video consultation" hint="15 minutes, free." />
                    <x-ui.radio value="home" label="Home visit" disabled hint="Not available in your area." />
                </x-ui.choice-group>

                <x-ui.choice-group label="Length" name="r_length" layout="inline" selected="medium">
                    <x-ui.radio value="short" label="Short" />
                    <x-ui.radio value="medium" label="Medium" />
                    <x-ui.radio value="long" label="Long" />
                </x-ui.choice-group>

                <x-ui.choice-group label="Payment" name="r_pay" error="Choose how you'll pay.">
                    <x-ui.radio value="card" label="Card on file" />
                    <x-ui.radio value="salon" label="Pay at the salon" />
                </x-ui.choice-group>
            </div>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">Cards</h2>
            <p class="muted" style="margin-top: calc(-1 * var(--space-2))">For choices that need a sentence of detail. The whole tile is the click target.</p>
            <div class="stack">
                <x-ui.choice-group label="Stylist" name="k_stylist" layout="cards" selected="ana">
                    <x-ui.radio card value="ana" label="Ana Reyes" hint="Color specialist" aside="From $65" />
                    <x-ui.radio card value="leo" label="Leo Park" hint="Cuts and fades" aside="From $40" />
                    <x-ui.radio card value="any" label="First available" hint="Soonest opening" />
                </x-ui.choice-group>

                <x-ui.choice-group label="Extras" name="k_extras" layout="cards" optional>
                    <x-ui.checkbox card value="scalp" label="Scalp massage" hint="10 minutes" aside="+$15" />
                    <x-ui.checkbox card value="style" label="Blowout finish" hint="20 minutes" aside="+$25" />
                </x-ui.choice-group>
            </div>
        </section>

        <section class="card card--padded">
            <h2 class="section-title">Toggle</h2>
            <div class="gallery-grid">
                <div class="stack" style="gap: var(--space-3)">
                    <p class="eyebrow">States</p>
                    <x-ui.toggle name="t_off" label="Off" />
                    <x-ui.toggle name="t_on" label="On" checked />
                    <x-ui.toggle name="t_disabled" label="Disabled" disabled />
                    <x-ui.toggle name="t_disabled_on" label="Disabled and on" checked disabled />
                </div>

                <x-ui.choice-group label="Notifications" name="t_notify" layout="list" :selected="['sms', 'email']" style="grid-column: span 2">
                    <x-ui.toggle align="end" value="sms" label="Text reminders" hint="The day before your appointment." />
                    <x-ui.toggle align="end" value="email" label="Email receipts" hint="After each visit." />
                    <x-ui.toggle align="end" value="promo" label="Offers and news" hint="About once a month." />
                </x-ui.choice-group>
            </div>
        </section>
    </div>
</x-layout>
