<x-docs.layout :page="$page">
    <x-docs.example file="kanban.board" heading="Board" />

    <h2>Usage</h2>
    <p>Columns of cards that move between stages: today's appointments from waiting to done, or requests from new to approved. Drag with a mouse or a finger, or move cards with the keyboard.</p>
    <p>Nothing changes on the server until you save it. After a drop, <code>kanban:move</code> fires with <code>{ id, from, to, index, card, revert() }</code>; if saving fails, call <code>revert()</code> and the card goes back.</p>
    <x-docs.code lang="js">
        board.addEventListener('kanban:move', async (event) => {
            const { id, to, index, revert } = event.detail;
            const ok = await fetch(`/appointments/${id}/stage`, {
                method: 'PATCH', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ stage: to, position: index }),
            }).then((r) => r.ok);
            if (!ok) { revert(); toast({ message: 'Couldn’t move it. Try again.', variant: 'danger' }); }
        });
    </x-docs.code>
    <ul>
        <li><code>limit</code> on a column shows "3 / 4", and turns amber when it's over.</li>
        <li>A card's <code>tone</code> gives it a colored edge, like schedule events.</li>
        <li>Inside a card, use any markup; <code>kanban-card__title</code>, <code>__meta</code> and <code>__footer</code> are styled for you.</li>
    </ul>

    <h2>Accessibility</h2>
    <ul>
        <li>Focus a card, press Space to pick it up, arrow keys to move it between and within columns, Space to drop, Escape to put it back.</li>
        <li>Every step is announced: "Picked up Maria Lopez in Waiting, position 1 of 2."</li>
        <li>Links and buttons inside a card still work; a click that wasn't a drag goes through.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="kanban" />
    <h3>Column</h3>
    <x-docs.props of="kanban-column" />
    <h3>Card</h3>
    <x-docs.props of="kanban-card" />
</x-docs.layout>
