<x-docs.layout :page="$page">
    <x-ui.banner variant="info" title="The same text your coding agent reads">
        This page is the package's <code>docs/conventions.md</code>, rendered. Agents find it through <code>llms.txt</code>.
    </x-ui.banner>
    <div class="docs-markdown">
        {!! \App\Docs\Markdown::package('docs/conventions.md') !!}
    </div>
</x-docs.layout>
