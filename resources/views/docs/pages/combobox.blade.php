<x-docs.layout :page="$page">
    <x-docs.example file="combobox.options" heading="Options" height="260px" />

    <h2>Usage</h2>
    <p>Type to filter a list, then pick one. Use it for lists too long for a <a href="{{ route('docs', 'select') }}">select</a>: clients, services, staff. Matching ignores case and accents, and searches descriptions too.</p>
    <p>Options can be <code>value =&gt; label</code>, a plain list, or arrays with a <code>description</code>, a <code>group</code>, <code>disabled</code>, or an <code>avatar</code> (a name, shown as initials).</p>

    <h2>Searching the server</h2>
    <p>With <code>source</code>, it calls your URL as you type (<code>?q=mar</code>) and shows what comes back. Requests are debounced, and a newer search cancels an older one. Build the response with <code>Combobox::options()</code>:</p>
    <x-docs.example file="combobox.source" heading="Server search" height="260px" />
    <x-docs.code lang="php" label="routes/web.php">
        Route::get('/clients/search', fn (Request $request) => Combobox::options(
            Client::search($request->query('q'))->limit(20)->get(),
            fn ($c) => ['value' => $c->id, 'label' => $c->name, 'description' => $c->phone, 'avatar' => $c->name],
        ));
    </x-docs.code>

    <h2>Creating what's typed</h2>
    <p>With <code>create</code>, the list ends with "Add “Rosa” as a new client". Choosing it fires <code>combobox:create</code> with the text; your code creates the record (in a dialog, say) and picks it:</p>
    <x-docs.code lang="js">
        document.addEventListener('combobox:create', async (event) => {
            const client = await createClient(event.detail.query);
            dsCombobox.select(event.target, { value: client.id, label: client.name });
        });
    </x-docs.code>

    <h2>What it posts</h2>
    <p>The chosen value, under the field's <code>name</code>. The text box itself has no name, so what someone typed is never mistaken for a choice: leaving the field puts back the chosen label, or clears it. <code>combobox:change</code> fires with <code>{ value, label, option }</code>.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>It follows the ARIA combobox pattern: Down and Up move through options, Enter chooses, Escape closes (or, when closed, clears), Alt+Down opens without typing.</li>
        <li>The number of results is announced as it changes ("4 results").</li>
        <li>Disabled options are announced as unavailable and skipped.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="combobox" />
</x-docs.layout>
