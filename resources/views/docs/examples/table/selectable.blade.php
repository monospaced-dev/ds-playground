<div style="width: 100%">
    <x-ui.table label="Waitlist" selectable density="compact">
        <x-slot:header>
            <strong>Waitlist</strong>
        </x-slot:header>
        <x-slot:bulk>
            <x-ui.button size="small" onclick="toast('Texted the selected clients')">Text selected</x-ui.button>
        </x-slot:bulk>
        <thead>
            <tr>
                <th class="is-shrink"><x-ui.checkbox data-select-all aria-label="Select all" /></th>
                <th>Client</th>
                <th>Wants</th>
                <th>Since</th>
            </tr>
        </thead>
        <tbody>
            @foreach ([['Rosa Diaz', 'Sat morning, any stylist', 'Dec 10'], ['Leo Kim', 'Fri after 4 PM, Ana', 'Dec 11'], ['Ava Chen', 'Any time this week', 'Dec 12']] as $i => [$name, $wants, $since])
                <tr>
                    <td><x-ui.checkbox data-select-row :value="$i" :aria-label="'Select '.$name" /></td>
                    <td>{{ $name }}</td>
                    <td class="is-muted">{{ $wants }}</td>
                    <td class="is-muted">{{ $since }}</td>
                </tr>
            @endforeach
        </tbody>
    </x-ui.table>
</div>
