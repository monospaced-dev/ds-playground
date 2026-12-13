<div class="docs-row">
    @foreach (array_keys(\Monospaced\DesignSystem\Status::all()) as $key)
        <x-ui.status :is="$key" />
    @endforeach
</div>
