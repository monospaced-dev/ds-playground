<x-layout title="Playground">
    <h1 class="page-title">Button playground</h1>
    <p class="page-lead">Change the props on the left. The preview is the real <code>x-ui.button</code> Blade component rendered by the server, so what you see is exactly what you'd ship.</p>

    <div class="playground">
        <form method="GET" action="{{ route('playground') }}" class="card card--padded controls" id="controls">
            <x-ui.form-control label="Label" name="label">
                <x-ui.text-input :value="$s['label']" maxlength="40" />
            </x-ui.form-control>

            <div class="form-row">
                <x-ui.form-control label="Variant" name="variant">
                    <x-ui.select :options="$opts['variant']" :value="$s['variant']" />
                </x-ui.form-control>

                <x-ui.form-control label="Size" name="size">
                    <x-ui.select :options="$opts['size']" :value="$s['size']" />
                </x-ui.form-control>
            </div>

            <div class="form-row">
                <x-ui.form-control label="Leading icon" name="leading">
                    <x-ui.select :options="$opts['leading']" :value="$s['leading']" />
                </x-ui.form-control>

                <x-ui.form-control label="Trailing icon" name="trailing">
                    <x-ui.select :options="$opts['trailing']" :value="$s['trailing']" />
                </x-ui.form-control>
            </div>

            <div class="field">
                <span class="field-label">State</span>
                <div class="checks">
                    @foreach (['loading', 'disabled', 'block'] as $flag)
                        <label class="check">
                            <input type="checkbox" name="{{ $flag }}" value="1" @checked($s[$flag])>
                            {{ $flag }}
                        </label>
                    @endforeach
                </div>
            </div>

            <x-ui.button type="submit" block>Update preview</x-ui.button>
            <p class="field-hint">Changes also apply on their own as you edit.</p>
        </form>

        <div class="card">
            <div class="stage">
                <div class="stage-inner {{ $s['block'] ? 'is-block' : '' }}">
                    <x-ui.button
                        :variant="$s['variant']"
                        :size="$s['size']"
                        :loading="$s['loading']"
                        :disabled="$s['disabled']"
                        :block="$s['block']"
                    >
                        @if ($s['leading'] !== 'none')
                            <x-slot:leading><x-dynamic-component :component="'icon.'.$s['leading']" /></x-slot:leading>
                        @endif
                        {{ $s['label'] }}
                        @if ($s['trailing'] !== 'none')
                            <x-slot:trailing><x-dynamic-component :component="'icon.'.$s['trailing']" /></x-slot:trailing>
                        @endif
                    </x-ui.button>
                </div>
            </div>
            <div class="code-bar">
                <span class="eyebrow" style="margin:0">Blade</span>
                <x-ui.button variant="ghost" size="small" data-copy-target="snippet">Copy</x-ui.button>
            </div>
            <pre class="code" id="snippet" tabindex="0" aria-label="Blade for this form">{{ $code }}</pre>
        </div>
    </div>

    {{-- Auto-submit the controls when something changes --}}
    <script>
        (() => {
            const form = document.getElementById('controls');
            let timer;
            form.addEventListener('change', () => form.requestSubmit());
            form.elements.label.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => form.requestSubmit(), 500);
            });
            // keep the cursor in the label field after the reload
            if (sessionStorage.getItem('pg-focus') === 'label') {
                const el = form.elements.label; el.focus(); el.setSelectionRange(el.value.length, el.value.length);
            }
            form.addEventListener('submit', () => {
                sessionStorage.setItem('pg-focus', document.activeElement === form.elements.label ? 'label' : '');
            });
        })();
    </script>
</x-layout>
