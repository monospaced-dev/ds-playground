<div class="docs-stack" style="max-width: 520px">
    @foreach (['badge' => 'Badge', 'dot' => 'Dot'] as $style => $name)
        <div data-status-style="{{ $style }}" class="docs-row">
            <span class="docs-note" style="width: 56px">{{ $name }}</span>
            <x-ui.status is="confirmed" />
            <x-ui.status is="deposit_due" />
            <x-ui.status is="cancelled" />
        </div>
    @endforeach
    <div data-status-style="edge" class="docs-stack" style="gap: var(--space-2)">
        <span class="docs-note">Edge</span>
        <x-ui.card padding="small" status="confirmed">Maya Chen · Tue 2:00 PM · <x-ui.status is="confirmed" /></x-ui.card>
        <x-ui.card padding="small" status="deposit_due">Rosa Diaz · Wed 10:30 AM · <x-ui.status is="deposit_due" /></x-ui.card>
        <x-ui.card padding="small" status="cancelled">Leo Park · Thu 9:00 AM · <x-ui.status is="cancelled" /></x-ui.card>
    </div>
</div>
