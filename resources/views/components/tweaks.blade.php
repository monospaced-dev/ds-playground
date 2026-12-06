{{--
    Tweaks panel (playground only, not part of the design system).
    Adjusts tokens live on every page; public/js/tweaks.js does the work.
--}}
@php
    $swatches = [
        '#1C0221' => 'Aubergine (default)',
        '#1F2937' => 'Graphite',
        '#0B3B5C' => 'Deep blue',
        '#0F5132' => 'Forest',
        '#7C2D12' => 'Rust',
        '#BE185D' => 'Raspberry',
        '#6D28D9' => 'Violet',
        '#0E7490' => 'Teal',
    ];
@endphp

<aside id="tweaks" class="tweaks" aria-labelledby="tweaks-title" hidden>
    <header class="tweaks__header">
        <div>
            <h2 class="tweaks__title" id="tweaks-title">Tweaks</h2>
            <span class="tweaks__status muted" data-changed-count>Defaults</span>
        </div>
        <x-ui.icon-button variant="ghost" size="small" aria-label="Close tweaks" data-tweaks-close><x-icon.x /></x-ui.icon-button>
    </header>

    <div class="tweaks__body">
        <section class="tweaks__section">
            <h3 class="tweaks__heading">Brand color</h3>
            <div class="tweaks__swatches" role="group" aria-label="Presets">
                @foreach ($swatches as $hex => $name)
                    <button type="button" class="tweaks__swatch" data-swatch="{{ $hex }}" style="--swatch: {{ $hex }}"
                        aria-label="{{ $name }}" title="{{ $name }}" aria-pressed="false"></button>
                @endforeach
            </div>
            <div class="tweaks__color">
                <input type="color" name="tw-primary" value="#1c0221" aria-label="Pick a brand color" class="tweaks__picker">
                <x-ui.text-input name="tw-primary-hex" size="small" value="#1C0221" maxlength="7" spellcheck="false" aria-label="Brand color hex" style="flex: 1; font-family: var(--fontStack-mono)" />
            </div>
            <p class="tweaks__hint">Button text contrast <span class="badge badge--success" data-contrast>…</span></p>
        </section>

        <section class="tweaks__section">
            <h3 class="tweaks__heading">Shape</h3>
            <label class="tweaks__range">
                <span class="tweaks__label">Corner radius <output data-readout="radius">100%</output></span>
                <input type="range" name="tw-radius" min="0" max="250" step="10" value="100">
            </label>
            <x-ui.toggle name="tw-pill" label="Pill-shaped buttons and inputs" />
        </section>

        <section class="tweaks__section">
            <h3 class="tweaks__heading">Size</h3>
            <label class="tweaks__range">
                <span class="tweaks__label">Text size <output data-readout="textSize">16px</output></span>
                <input type="range" name="tw-textSize" min="13" max="19" step="1" value="16">
            </label>
            <label class="tweaks__range">
                <span class="tweaks__label">Density <output data-readout="density">100%</output></span>
                <input type="range" name="tw-density" min="75" max="130" step="5" value="100">
            </label>
        </section>

        <section class="tweaks__section">
            <h3 class="tweaks__heading">Depth and motion</h3>
            <label class="tweaks__range">
                <span class="tweaks__label">Shadow strength <output data-readout="shadow">100%</output></span>
                <input type="range" name="tw-shadow" min="0" max="250" step="10" value="100">
            </label>
            <label class="tweaks__range">
                <span class="tweaks__label">Animation speed <output data-readout="motion">100%</output></span>
                <input type="range" name="tw-motion" min="0" max="300" step="25" value="100">
            </label>
            <p class="tweaks__hint">Higher is slower. 0 turns motion off. Open a menu or dialog to feel it.</p>
        </section>

        <section class="tweaks__section">
            <h3 class="tweaks__heading">Typeface</h3>
            <x-ui.select name="tw-font" size="small" aria-label="Typeface" :options="['geist' => 'Geist (default)', 'inter' => 'Inter', 'system' => 'System UI']" />
        </section>

        <section class="tweaks__section">
            <h3 class="tweaks__heading">Status style</h3>
            <x-ui.choice-group label="How booking statuses look" name="tw-statusStyle" selected="badge" class="tweaks__choices">
                <x-ui.radio value="badge" label="Badge" hint="Tinted pill, the package default" />
                <x-ui.radio value="dot" label="Dot and word" hint="Quieter: color only on the dot" />
                <x-ui.radio value="edge" label="Edge" hint="Dot and word, plus a colored bar on the row or card" />
            </x-ui.choice-group>
            <p class="tweaks__hint">See it on Preview. This is a pattern, not a token, so Copy CSS and Copy tokens leave it out.</p>
        </section>
    </div>

    <footer class="tweaks__footer">
        <x-ui.button size="small" variant="ghost" data-tweaks-reset>Reset</x-ui.button>
        <span class="table-bar__spacer"></span>
        <x-ui.button size="small" data-tweaks-copy-css>Copy CSS</x-ui.button>
        <x-ui.button size="small" variant="primary" data-tweaks-copy-tokens>Copy tokens</x-ui.button>
    </footer>
</aside>
