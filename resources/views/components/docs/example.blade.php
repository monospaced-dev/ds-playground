{{--
    A live example and its Blade source, from resources/views/docs/examples/{name}.blade.php
    (dots for folders: "button.variants"). The file is rendered for the preview and shown as
    the code, so they can't disagree.

    <x-docs.example file="button.variants" heading="Variants" />

    Props: file (required), heading (names the tabs for screen readers), align (center | start),
    padded (bool, default true), height (min height of the preview, e.g. "260px").
--}}
@props(['file', 'heading' => null, 'align' => 'center', 'padded' => true, 'height' => null])
{{-- Not "name" or "title": components inside the example read those from their parents (@aware) --}}
@php
    $path = resource_path('views/docs/examples/'.str_replace('.', '/', $file).'.blade.php');
    $id = 'ex-'.str_replace('.', '-', $file);
@endphp
<div {{ $attributes->class('docs-example') }}>
    <x-ui.tabs :label="($heading ?? 'Example').' example'" :id="$id" :tabs="['preview' => 'Preview', 'code' => 'Code']">
        <x-slot:preview>
            <div @class(['docs-example__preview', 'docs-example__preview--start' => $align === 'start', 'docs-example__preview--flush' => ! $padded]) @if ($height) style="min-height: {{ $height }}" @endif>
                @include('docs.examples.'.$file)
            </div>
        </x-slot:preview>
        <x-slot:code>
            <x-docs.code :code="file_get_contents($path)" :label="$heading" class="docs-code--flush" />
        </x-slot:code>
    </x-ui.tabs>
</div>
