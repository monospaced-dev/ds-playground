@php
    $clients = new \Illuminate\Pagination\LengthAwarePaginator(range(1, 25), 194, 25, 3, ['path' => '/clients']);
@endphp
<div style="width: 100%; max-width: 360px">
    <x-ui.pagination :paginator="$clients" noun="client" compact :summary="false" label="Client pages" />
</div>
