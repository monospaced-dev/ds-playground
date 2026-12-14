@php
    $groups = [
        'Text' => [
            ['fgColor-default', 'Body text and headings'],
            ['fgColor-muted', 'Hints, captions, secondary text'],
            ['fgColor-link', 'Links'],
        ],
        'Surfaces' => [
            ['bgColor-default', 'The page and cards'],
            ['bgColor-muted', 'Wells, code, quiet areas'],
            ['bgColor-inset', 'Recessed areas'],
            ['bgColor-inverse', 'Toasts and tooltips'],
        ],
        'Borders' => [
            ['borderColor-default', 'Cards, dividers, table frames'],
            ['borderColor-muted', 'Lines inside a card'],
            ['borderColor-emphasis', 'Edges of controls: fields, checkboxes (3:1)'],
        ],
    ];
    $roles = [
        'primary' => 'The main action and selection',
        'success' => 'Done, confirmed, paid',
        'attention' => 'Needs a look: due, pending',
        'danger' => 'Errors and destructive actions',
        'info' => 'Neutral news and hints',
    ];
    $ramps = ['neutral', 'primary', 'success', 'attention', 'danger', 'info'];
@endphp
<x-docs.layout :page="$page">
    <p>Colors are named for their job, not their hue: <code>--fgColor-muted</code> rather than "gray 600". Use the role names in your CSS and the light and dark modes take care of themselves. Click a swatch to copy its <code>var()</code>.</p>

    @foreach ($groups as $title => $tokens)
        <h2>{{ $title }}</h2>
        <div class="docs-swatches">
            @foreach ($tokens as [$token, $use])
                <button type="button" class="docs-swatch" data-copy-token="{{ $token }}" aria-label="Copy var(--{{ $token }})">
                    <span class="docs-swatch__chip" style="{{ str_starts_with($token, 'fgColor') ? 'color: var(--'.$token.')' : (str_starts_with($token, 'borderColor') ? 'box-shadow: inset 0 0 0 3px var(--'.$token.')' : 'background: var(--'.$token.')') }}">
                        @if (str_starts_with($token, 'fgColor')) Aa @endif
                    </span>
                    <span class="docs-swatch__body">
                        <span class="docs-swatch__name">--{{ $token }}</span>
                        <span class="docs-swatch__value" data-token-value="{{ $token }}"></span>
                        <span class="docs-note">{{ $use }}</span>
                    </span>
                </button>
            @endforeach
        </div>
    @endforeach

    <h2>Roles</h2>
    <p>Each state role comes as a set: text for use on the page, a muted background, an emphasis fill for badges, and a border. Primary is a fill (<code>--primary-bgColor</code>) and the text on it (<code>--primary-fgColor</code>).</p>
    <div class="docs-swatches">
        @foreach ($roles as $role => $use)
            @php
                // primary's set is a fill and the text on it; the others are text, a tint and an emphasis fill
                [$chip, $copy] = $role === 'primary'
                    ? ['background: var(--primary-bgColor); color: var(--primary-fgColor)', 'primary-bgColor']
                    : ["background: var(--{$role}-bgColor-muted); color: var(--{$role}-fgColor)", "{$role}-fgColor"];
            @endphp
            <button type="button" class="docs-swatch" data-copy-token="{{ $copy }}" aria-label="Copy var(--{{ $copy }})">
                <span class="docs-swatch__chip" style="{{ $chip }}">{{ ucfirst($role) }}</span>
                <span class="docs-swatch__body">
                    <span class="docs-swatch__name">--{{ $role }}-*</span>
                    <span class="docs-note">{{ $use }}</span>
                </span>
            </button>
        @endforeach
    </div>
    <x-docs.code label="Using role colors">
        .deposit-due {
            color: var(--attention-fgColor);
            background: var(--attention-bgColor-muted);
            box-shadow: inset 0 0 0 1px var(--attention-borderColor);
        }
    </x-docs.code>
    <p>For a booking's state, use <a href="https://github.com/monospaced-dev/design-system/blob/main/docs/card-and-status.md"><code>x-ui.status</code></a> instead of choosing colors on the page: it keeps one word, color and shape per state everywhere.</p>

    <h2>Scales</h2>
    <p>Under the roles are 12-step scales. They're here so you can see where the roles come from; use the role names in your own CSS, because a step that works in light mode is the wrong one in dark.</p>
    <div class="docs-ramp-scale" aria-hidden="true"><span></span>@for ($i = 1; $i <= 12; $i++)<span>{{ $i }}</span>@endfor</div>
    @foreach ($ramps as $ramp)
        <div class="docs-ramp">
            <span class="docs-ramp__name">{{ ucfirst($ramp) }}</span>
            @for ($i = 1; $i <= 12; $i++)
                <span class="docs-ramp__step" style="background: var(--{{ $ramp }}-{{ $i }})" title="--{{ $ramp }}-{{ $i }}"></span>
            @endfor
        </div>
    @endforeach

    <h2>Contrast</h2>
    <ul>
        <li>Text roles meet 4.5:1 on the surfaces they're meant for, in both modes. Muted text is for secondary information, never the only copy of something important.</li>
        <li>Control edges (<code>--borderColor-emphasis</code>) and the focus ring meet 3:1, as WCAG 1.4.11 asks for anything whose outline is its shape.</li>
        <li><code>--borderColor-default</code> is softer (about 1.4:1) and only for cards and dividers, where the edge isn't the only cue.</li>
        <li>Color is never the only signal: statuses also have a word and a dot shape, errors an icon and a message.</li>
    </ul>
</x-docs.layout>
