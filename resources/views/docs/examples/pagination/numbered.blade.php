@php
    // In a controller: $clients = Client::paginate(25)->withQueryString();
    $clients = new \Illuminate\Pagination\LengthAwarePaginator(range(1, 25), 194, 25, 3, ['path' => '/clients']);
@endphp
<div style="width: 100%">
    <x-ui.pagination :paginator="$clients" noun="client" />
</div>
