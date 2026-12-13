@php
    $rows = [
        ['9:30 AM', 'Maria Lopez', 'Balayage', 'Ana Reyes', 'confirmed', '$210.00'],
        ['10:00 AM', 'Rosa Diaz', 'Haircut', 'Leo Park', 'deposit_due', '$40.00'],
        ['11:15 AM', 'Sam Kim', 'Gloss', 'Ana Reyes', 'checked_in', '$45.00'],
        ['1:00 PM', 'Jo Patel', 'Kids cut', 'Leo Park', 'cancelled', '$25.00'],
    ];
@endphp
<div style="width: 100%">
    <x-ui.table label="Today's appointments" hover>
        <thead>
            <tr>
                <x-ui.th sort="time" default>Time</x-ui.th>
                <x-ui.th sort="client">Client</x-ui.th>
                <th>Service</th>
                <th>Stylist</th>
                <th>Status</th>
                <x-ui.th sort="price" numeric>Price</x-ui.th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as [$time, $client, $service, $stylist, $status, $price])
                <tr {{ \Monospaced\DesignSystem\Status::attributes($status) }}>
                    <td class="is-shrink tabular-nums">{{ $time }}</td>
                    <td>{{ $client }}</td>
                    <td class="is-muted">{{ $service }}</td>
                    <td>{{ $stylist }}</td>
                    <td><x-ui.status :is="$status" /></td>
                    <td class="is-numeric">{{ $price }}</td>
                </tr>
            @endforeach
        </tbody>
    </x-ui.table>
</div>
