<x-docs.layout :page="$page">
    <x-docs.example file="pagination.numbered" heading="Pagination" />

    <h2>Usage</h2>
    <p>Give it a Laravel paginator. It shows the first and last page, two pages around the current one, and "…" for the rest, with a "Showing 51–75 of 194 clients" summary. With a simple paginator (<code>simplePaginate</code>), it shows only Previous and Next.</p>
    <x-docs.code lang="php">
        $clients = Client::orderBy('name')->paginate(25)->withQueryString();
    </x-docs.code>
    <p><code>withQueryString()</code> keeps search, filters and sorting in the page links. When everything fits on one page, only the summary shows.</p>

    <h2>Compact</h2>
    <p>For phones and tight bars: "Page 3 of 8" between Previous and Next.</p>
    <x-docs.example file="pagination.compact" heading="Compact" />

    <h2>In Livewire</h2>
    <p>Use Livewire's <code>WithPagination</code> trait and pass the paginator as usual; the links update the component without a page load.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>It's a <code>&lt;nav&gt;</code> named "Pages"; give each pagination on a page its own <code>label</code>.</li>
        <li>The current page has <code>aria-current="page"</code>, and each link is named in full ("Page 4").</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="pagination" />
</x-docs.layout>
