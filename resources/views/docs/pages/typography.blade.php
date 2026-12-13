@php
    $styles = [
        ['display', 'Display', '32 / 40', 'Page titles on landing and sign-in pages'],
        ['titleLarge', 'Title large', '24 / 32', 'The title of a page'],
        ['title', 'Title', '20 / 28', 'Section headings, dialog titles'],
        ['bodyLarge', 'Body large', '16 / 24', 'Lead paragraphs, text on phones that must be easy to read'],
        ['body', 'Body', '14 / 20', 'Everything by default'],
        ['label', 'Label', '14 / 20, medium', 'Field labels, buttons, table headers'],
        ['small', 'Small', '13 / 18', 'Hints, secondary lines in lists'],
        ['caption', 'Caption', '12 / 16, medium', 'Badges, timestamps, overlines'],
    ];
@endphp
<x-docs.layout :page="$page">
    <p>One family, Geist, in three weights. Size and weight do the work color does elsewhere: there's no need for colored headings or italics for emphasis.</p>

    <h2>Type scale</h2>
    <div class="docs-type">
        @foreach ($styles as [$key, $name, $metrics, $use])
            <div class="docs-type__row">
                <div class="docs-type__meta">
                    <strong>{{ $name }}</strong>
                    <code>--text-{{ $key }}-*</code>
                    <span>{{ $metrics }}</span>
                </div>
                <p class="docs-type__sample" style="font-size: var(--text-{{ $key }}-size); line-height: var(--text-{{ $key }}-lineHeight); font-weight: var(--text-{{ $key }}-weight); letter-spacing: var(--text-{{ $key }}-tracking, normal)">{{ $use }}</p>
            </div>
        @endforeach
    </div>
    <p>Each style is a set of tokens: <code>-size</code>, <code>-lineHeight</code>, <code>-weight</code> and, for the large ones, <code>-tracking</code>. Use them together:</p>
    <x-docs.code lang="css">
        .page-title {
            font-size: var(--text-titleLarge-size);
            line-height: var(--text-titleLarge-lineHeight);
            font-weight: var(--text-titleLarge-weight);
            letter-spacing: var(--text-titleLarge-tracking);
        }
    </x-docs.code>

    <h2>Weights</h2>
    <ul>
        <li><strong>Regular (400)</strong> for reading.</li>
        <li><strong>Medium (500)</strong> for labels, buttons and anything you act on.</li>
        <li><strong>Semibold (600)</strong> for headings and the one number on a card that matters.</li>
    </ul>

    <h2>Numbers</h2>
    <p>Times, prices and counts that sit in columns use tabular figures, so they line up: add <code>font-variant-numeric: tabular-nums</code>, or the <code>tabular-nums</code> class. Tables and time slots already do.</p>
    <div class="docs-row docs-numbers">
        <div><span class="docs-note">Proportional</span><br>11:10 AM<br>$1,180.00</div>
        <div class="tabular-nums"><span class="docs-note">Tabular</span><br>11:10 AM<br>$1,180.00</div>
    </div>

    <h2>Fonts</h2>
    <p><code>--fontStack-sans</code> is Geist, and <code>--fontStack-mono</code> is Geist Mono for code and IDs. Both are served from the package and fall back to the system font while they load. Body text is 14px, which suits dense staff screens; on pages for the public, consider body large (16px) for paragraphs.</p>

    <h2>Writing</h2>
    <ul>
        <li>Sentence case everywhere: "Book appointment", not "Book Appointment".</li>
        <li>Lines of text no wider than about 70 characters.</li>
        <li>Say what happened and what to do next: "That time was just taken. Pick another."</li>
    </ul>
</x-docs.layout>
