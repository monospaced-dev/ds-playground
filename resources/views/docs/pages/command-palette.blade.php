<x-docs.layout :page="$page">
    <x-docs.example file="command-palette.palette" heading="Command palette" />

    <h2>Usage</h2>
    <p>Type to jump anywhere or do anything: pages, actions, and records found on the server. Put one in the layout; it opens with ⌘K (Ctrl K on Windows and Linux) or any button with <code>command="show-modal"</code> pointing at it. Try ⌘K on this page: it's the docs search.</p>
    <ul>
        <li><strong>items</strong> are always there: pages and actions, with a group, an icon or avatar, keywords to match and an optional shortcut.</li>
        <li><strong>source</strong> is a URL searched as you type, for records: clients, appointments. Results show under their own groups, after the matching items.</li>
        <li>An item with <code>href</code> goes there; one with <code>action</code> fires <code>command:run</code> and closes.</li>
        <li>Recently picked items show first when it opens empty (<code>recent</code>, per device).</li>
    </ul>
    <x-docs.code lang="js">
        document.addEventListener('command:run', (event) => {
            if (event.detail.action === 'new-appointment') Livewire.dispatch('new-appointment');
        });
    </x-docs.code>

    <h2>Accessibility</h2>
    <ul>
        <li>It's a modal dialog with a combobox and a listbox: Up and Down move, Enter picks, Escape closes and returns focus.</li>
        <li>The number of results is announced as it changes.</li>
        <li>Matching ignores case and accents, so "jose" finds "José".</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="command-palette" />
</x-docs.layout>
