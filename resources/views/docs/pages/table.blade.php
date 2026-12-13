<x-docs.layout :page="$page">
    <x-docs.example file="table.appointments" heading="Appointments" />

    <h2>Usage</h2>
    <p>A real <code>&lt;table&gt;</code> in a bordered frame. Write normal <code>thead</code>, <code>tbody</code>, <code>tr</code> and <code>td</code> inside; the frame styles them. Helpers on cells: <code>is-numeric</code> (right-aligned, tabular numbers), <code>is-shrink</code> (as narrow as its content) and <code>is-muted</code>.</p>
    <p>On a narrow screen the table scrolls sideways. When it does, its frame becomes a focusable region named after the table, so keyboard users can scroll to the hidden columns.</p>

    <h2>Sorting</h2>
    <p><code>x-ui.th</code> with <code>sort</code> is a link that sorts on the server through the query string (<code>?sort=price&amp;dir=desc</code>), and sets <code>aria-sort</code>. In the controller:</p>
    <x-docs.code lang="php">
        $sort = in_array($request->sort, ['time', 'client', 'price']) ? $request->sort : 'time';
        $appointments = Appointment::orderBy($sort, $request->dir === 'desc' ? 'desc' : 'asc')
            ->paginate(25)->withQueryString();
    </x-docs.code>

    <h2>Selecting rows</h2>
    <p><code>selectable</code> wires up row checkboxes (<code>data-select-row</code>) and a select-all box (<code>data-select-all</code>), and shows the <code>bulk</code> slot while any rows are checked.</p>
    <x-docs.example file="table.selectable" heading="Selectable" />

    <h2>Statuses</h2>
    <p>Tie a row to a status with <code>Status::attributes()</code>, as in the first example: the edge status style colors the row, and ended rows (cancelled) recede.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>Give every table a <code>label</code> or a visible <code>caption</code>; it names the table and its scroll region.</li>
        <li>Column headers are <code>th</code> with <code>scope="col"</code>; a header with no text (a column of buttons) still needs one for screen readers (<code>&lt;span class="sr-only"&gt;Actions&lt;/span&gt;</code>).</li>
        <li>Each row checkbox needs a name, like "Select Rosa Diaz".</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="table" />
    <h3>Column header</h3>
    <x-docs.props of="th" />
</x-docs.layout>
