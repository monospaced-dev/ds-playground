{{--
    A code sample with a copy button. The code is the slot, or code="…" (keeps whitespace exactly).
    <x-docs.code lang="bash">composer require monospaced/design-system</x-docs.code>
--}}
@props(['lang' => 'blade', 'code' => null, 'label' => null])
@php
    $source = $code ?? (string) $slot;
    $source = rtrim(preg_replace('/^\n+/', '', $source));
    // Remove the indentation common to every line, so samples can be indented in the page
    // (@verbatim eats the first line's indentation, so a flush first line doesn't count)
    preg_match_all('/^( *)\S/m', $source, $m);
    $indents = array_map('strlen', $m[1]);
    if (count($indents) > 1 && $indents[0] === 0) {
        array_shift($indents);
    }
    $indent = $indents ? min($indents) : 0;
    $source = preg_replace('/^ {'.$indent.'}/m', '', $source);
    // Wide code scrolls, and becomes a named region; the first line keeps names unique on a page
    $first = \Illuminate\Support\Str::limit(trim(strtok($source, "\n") ?: ''), 48);
    $regionName = \App\Docs\Docs::uniqueLabel(($label ? $label.': ' : 'Code: ').$first);
@endphp
<div {{ $attributes->class('docs-code') }}>
    @if ($label)
        <p class="docs-code__label">{{ $label }}</p>
    @endif
    <pre class="docs-code__pre" data-scroll-region data-scroll-label="{{ $regionName }}"><code data-lang="{{ $lang }}">{!! \App\Docs\Highlighter::highlight($source, $lang) !!}</code></pre>
    <x-ui.icon-button variant="ghost" size="small" aria-label="Copy code" class="docs-code__copy" data-docs-copy><x-icon.copy /></x-ui.icon-button>
</div>
