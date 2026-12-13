<x-ui.card style="width: 100%; max-width: 420px">
    <x-ui.loading label="Loading appointments">
        <div class="docs-stack">
            @foreach (range(1, 3) as $i)
                <div class="docs-row" style="flex-wrap: nowrap">
                    <x-ui.skeleton shape="circle" />
                    <div style="flex: 1"><x-ui.skeleton :lines="2" /></div>
                </div>
            @endforeach
        </div>
    </x-ui.loading>
</x-ui.card>
