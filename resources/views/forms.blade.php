<x-layout title="Forms">
    <h1 class="page-title">Form playground</h1>
    <p class="page-lead">FormControl wraps a label, an input, a hint and a validation message. The input reads its name, id and error from the FormControl around it, so each field is one short block of Blade.</p>

    <div class="playground">
        <form method="GET" action="{{ route('forms') }}" class="card card--padded controls" id="controls">
            <x-ui.form-control label="Control" name="control">
                <x-ui.select :options="$opts['control']" :value="$s['control']" />
            </x-ui.form-control>

            <x-ui.form-control label="Label" name="label">
                <x-ui.text-input :value="$s['label']" maxlength="40" />
            </x-ui.form-control>

            <x-ui.form-control label="Hint" name="hint" optional>
                <x-ui.text-input :value="$s['hint']" maxlength="80" />
            </x-ui.form-control>

            <x-ui.form-control label="Placeholder" name="placeholder" optional>
                <x-ui.text-input :value="$s['placeholder']" maxlength="40" />
            </x-ui.form-control>

            <div class="form-row">
                <x-ui.form-control label="Type" name="type">
                    <x-ui.select :options="$opts['type']" :value="$s['type']" :disabled="$s['control'] !== 'text-input'" />
                </x-ui.form-control>

                <x-ui.form-control label="Size" name="size">
                    <x-ui.select :options="$opts['size']" :value="$s['size']" :disabled="$s['control'] === 'textarea'" />
                </x-ui.form-control>
            </div>

            <x-ui.form-control label="Leading icon" name="leading">
                <x-ui.select :options="$opts['leading']" :value="$s['leading']" :disabled="$s['control'] !== 'text-input'" />
            </x-ui.form-control>

            <div class="field">
                <span class="field-label">State</span>
                <div class="checks">
                    @foreach (['optional', 'disabled', 'invalid'] as $flag)
                        <label class="check">
                            <input type="checkbox" name="{{ $flag }}" value="1" @checked($s[$flag])>
                            {{ $flag }}
                        </label>
                    @endforeach
                </div>
            </div>

            <x-ui.form-control label="Error message" name="message" :disabled="! $s['invalid']">
                <x-ui.text-input :value="$s['message']" maxlength="80" />
            </x-ui.form-control>

            <noscript><x-ui.button type="submit" block>Update preview</x-ui.button></noscript>
        </form>

        <div class="card">
            <div class="stage">
                <div class="stage-inner is-block">
                    <div style="width: 100%">
                        <x-ui.form-control
                            :label="$s['label']"
                            name="preview"
                            :hint="$s['hint'] ?: null"
                            :error="$s['invalid'] ? $s['message'] : false"
                            :optional="$s['optional']"
                            :disabled="$s['disabled']"
                        >
                            @if ($s['control'] === 'select')
                                <x-ui.select :size="$s['size']" :placeholder="$s['placeholder'] ?: null"
                                    :options="['Haircut', 'Color', 'Blowout', 'Consultation']" />
                            @elseif ($s['control'] === 'textarea')
                                <x-ui.textarea :placeholder="$s['placeholder'] ?: null" />
                            @else
                                <x-ui.text-input :type="$s['type']" :size="$s['size']" :placeholder="$s['placeholder'] ?: null">
                                    @if ($s['leading'] !== 'none')
                                        <x-slot:leading><x-dynamic-component :component="'icon.'.$s['leading']" /></x-slot:leading>
                                    @endif
                                </x-ui.text-input>
                            @endif
                        </x-ui.form-control>
                    </div>
                </div>
            </div>
            <div class="code-bar">
                <span class="eyebrow" style="margin:0">Blade</span>
                <x-ui.button variant="ghost" size="small" data-copy-target="snippet">Copy</x-ui.button>
            </div>
            <pre class="code" id="snippet" tabindex="0" aria-label="Blade for this form">{{ $code }}</pre>
        </div>
    </div>

    <section class="card card--padded" style="margin-top: var(--space-5)">
        <h2 class="section-title">States</h2>
        <div class="gallery-grid">
            <x-ui.form-control label="Default" name="g_default" hint="Helper text sits under the input.">
                <x-ui.text-input placeholder="maria@example.com" />
            </x-ui.form-control>

            <x-ui.form-control label="With a value" name="g_value">
                <x-ui.text-input value="Maria Lopez" />
            </x-ui.form-control>

            <x-ui.form-control label="Optional" name="g_optional" optional>
                <x-ui.text-input type="tel" placeholder="(210) 555-0142">
                    <x-slot:leading><x-icon.phone /></x-slot:leading>
                </x-ui.text-input>
            </x-ui.form-control>

            <x-ui.form-control label="Invalid" name="g_invalid" error="Enter an email address like name@example.com.">
                <x-ui.text-input type="email" value="maria@">
                    <x-slot:leading><x-icon.mail /></x-slot:leading>
                </x-ui.text-input>
            </x-ui.form-control>

            <x-ui.form-control label="Disabled" name="g_disabled" hint="Set by your salon owner." disabled>
                <x-ui.text-input value="Downtown studio" />
            </x-ui.form-control>

            <x-ui.form-control label="With a unit" name="g_unit">
                <x-ui.text-input type="number" value="45" min="5" step="5">
                    <x-slot:trailing>minutes</x-slot:trailing>
                </x-ui.text-input>
            </x-ui.form-control>

            <x-ui.form-control label="Select" name="g_select">
                <x-ui.select placeholder="Choose a service" :options="['Haircut', 'Color', 'Blowout']" />
            </x-ui.form-control>

            <x-ui.form-control label="Date" name="g_date">
                <x-ui.text-input type="date" :value="now()->addDay()->toDateString()" />
            </x-ui.form-control>

            <x-ui.form-control label="Notes" name="g_notes" hint="Grows as you type." optional>
                <x-ui.textarea rows="2" placeholder="Allergic to some hair dyes" />
            </x-ui.form-control>
        </div>

        <h3 class="eyebrow" style="margin-top: var(--space-6)">Sizes</h3>
        <div class="gallery-grid">
            @foreach (['small', 'medium', 'large'] as $size)
                <x-ui.form-control :label="ucfirst($size)" :name="'g_size_'.$size">
                    <x-ui.text-input :size="$size" placeholder="Search clients">
                        <x-slot:leading><x-icon.search /></x-slot:leading>
                    </x-ui.text-input>
                </x-ui.form-control>
            @endforeach
        </div>

        <h3 class="eyebrow" style="margin-top: var(--space-6)">On its own, without a label</h3>
        <div class="row">
            <x-ui.text-input type="search" size="small" name="q" aria-label="Search appointments" placeholder="Search appointments" style="width: 260px">
                <x-slot:leading><x-icon.search /></x-slot:leading>
            </x-ui.text-input>
            <x-ui.button size="small">Filter</x-ui.button>
        </div>
    </section>


    <section class="card card--padded" aria-labelledby="files-title" style="margin-top: var(--space-5)">
        <h2 class="section-title" id="files-title">File upload</h2>
        <form method="POST" action="{{ route('forms.files') }}" enctype="multipart/form-data" class="fu-grid" novalidate>
            @csrf
            <x-ui.form-control label="Profile photo" name="photo" hint="Uploads as soon as you choose it.">
                <x-ui.file-upload accept="image/*" types="An image" :max-size="2" :upload="route('uploads.store')" />
            </x-ui.form-control>
            <x-ui.form-control label="Documents" name="documents" hint="Sent when you press Save.">
                <x-ui.file-upload multiple accept=".pdf,image/jpeg,image/png" types="PDF, JPG or PNG" :max-size="5" :max-files="3" />
            </x-ui.form-control>
            <div class="fu-actions">
                <x-ui.button type="submit" variant="primary">Save</x-ui.button>
                <span class="muted" style="font-size: var(--text-small-size)">Try a file over the limit, a fourth document, or a .txt. Save with nothing to see the errors.</span>
            </div>
        </form>
        <div class="fu-grid" style="margin-top: var(--space-5)">
            <x-ui.form-control label="Disabled" name="fu_disabled" disabled>
                <x-ui.file-upload />
            </x-ui.form-control>
        </div>
    </section>

    <script>
        (() => {
            const form = document.getElementById('controls');
            let timer;
            const submit = () => form.requestSubmit();
            form.addEventListener('change', (e) => { if (e.target.type !== 'text') submit(); });
            form.addEventListener('input', (e) => {
                if (e.target.type !== 'text') return;
                clearTimeout(timer);
                timer = setTimeout(submit, 500);
            });
            const last = sessionStorage.getItem('forms-focus');
            if (last && form.elements[last]) {
                const el = form.elements[last];
                el.focus();
                if (el.setSelectionRange && el.type === 'text') el.setSelectionRange(el.value.length, el.value.length);
            }
            form.addEventListener('submit', () => {
                sessionStorage.setItem('forms-focus', document.activeElement?.name || '');
            });
        })();
    </script>
</x-layout>
