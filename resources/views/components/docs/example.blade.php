{{--
    A live example and its Blade source, from resources/views/docs/examples/{name}.blade.php
    (dots for folders: "button.variants"). The file is rendered for the preview and shown as
    the code, so they can't disagree.

    <x-docs.example name="button.variants" title="Variants" />

    Props: name (required), title (the tabs' name for screen readers), align (center | start),
    padded (bool, default true), height (min height of the preview, e.g. "260px").
--}}
@props(['name', 'title' => null, 'align' => 'center', 'padded' => true, 'height' => null])
@php
    $file = resource_path('views/docs/examples/'.str_replace('.', '/', $name).'.blade.php');
    $id = 'ex-'.str_replace('.', '-', $name);
@endphp
<div {{ $attributes->class('docs-example') }}>
    <x-ui.tabs :label="($title ?? 'Example').' example'" :id="$id" :tabs="['preview' => 'Preview', 'code' => 'Code']">
        <x-slot:preview>
            <div @class(['docs-example__preview', 'docs-example__preview--start' => $align === 'start', 'docs-example__preview--flush' => ! $padded]) @if ($height) style="min-height: {{ $height }}" @endif>
                @include('docs.examples.'.$name)
            </div>
        </x-slot:preview>
        <x-slot:code>
            <x-docs.code :code="file_get_contents($file)" :label="$title" class="docs-code--flush" />
        </x-slot:code>
    </x-ui.tabs>
</div>
