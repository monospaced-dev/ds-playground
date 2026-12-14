<div style="width: 100%">
    <x-ui.kanban label="Today’s appointments" heading="h2" id="demo-board">
        <x-ui.kanban-column key="waiting" title="Waiting" tone="info">
            <x-ui.kanban-card id="1" tone="info">
                <p class="kanban-card__title">Maria Lopez</p>
                <p class="kanban-card__meta">Balayage · 2:00 PM</p>
            </x-ui.kanban-card>
            <x-ui.kanban-card id="2" tone="info">
                <p class="kanban-card__title">Rosa Diaz</p>
                <p class="kanban-card__meta">Haircut · 2:15 PM</p>
            </x-ui.kanban-card>
        </x-ui.kanban-column>
        <x-ui.kanban-column key="in_chair" title="In the chair" tone="primary" :limit="3">
            <x-ui.kanban-card id="3" tone="primary">
                <p class="kanban-card__title">Sam Kim</p>
                <p class="kanban-card__meta">Gloss · with Ana</p>
            </x-ui.kanban-card>
        </x-ui.kanban-column>
        <x-ui.kanban-column key="done" title="Done" tone="success" empty="Nobody's finished yet" />
    </x-ui.kanban>
</div>
<script>
    document.getElementById('demo-board')?.addEventListener('kanban:move', (event) => {
        toast(`Moved to ${event.detail.to.replace('_', ' ')}`);
    });
</script>
