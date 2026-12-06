{{--
    Table — a native <table> in a bordered, scrollable frame.
    Write normal <thead>/<tbody>/<tr>/<td> inside; use x-ui.th for sortable headers.

    <x-ui.table label="Appointments" hover selectable>
        <x-slot:header> ...title, filters, buttons... </x-slot:header>
        <x-slot:bulk> ...actions shown while rows are selected... </x-slot:bulk>
        <thead>...</thead>
        <tbody>...</tbody>
        <x-slot:footer> ...pagination... </x-slot:footer>
    </x-ui.table>

    Props:
      label       accessible name (aria-label on the table); use caption instead to show it
      caption     visible caption above the rows
      density     default | compact
      hover       bool, highlight the row under the pointer
      sticky      bool, header row stays put while the frame scrolls (give the frame a max-height)
      selectable  bool, wires up row checkboxes (data-select-row) and a select-all
                  checkbox (data-select-all); shows the bulk slot while any are checked

    Cell helpers (classes on th/td): is-numeric (right-aligned tabular numbers),
    is-shrink (as narrow as its content), is-muted.
--}}
@props([
    'label' => null,
    'caption' => null,
    'density' => 'default',
    'hover' => false,
    'sticky' => false,
    'selectable' => false,
])

<div {{ $attributes->class(['table-wrap']) }} @if ($selectable) data-table-select @endif>
    @if (isset($header) || isset($bulk))
        <div class="table-bar">
            @isset($header)
                <div class="table-bar__default">{{ $header }}</div>
            @endisset
            @isset($bulk)
                <div class="table-bulk" role="region" aria-label="Bulk actions">
                    <span class="table-bulk__count" aria-live="polite"><strong data-selected-count>0</strong> selected</span>
                    <span class="table-bar__spacer"></span>
                    {{ $bulk }}
                </div>
            @endisset
        </div>
    @endif

    <div class="table-scroll" @if ($sticky) style="max-height: var(--table-max-height, 480px); overflow-y: auto" @endif tabindex="-1">
        <table
            @class(['table', 'table--compact' => $density === 'compact', 'table--hover' => $hover, 'table--sticky' => $sticky])
            @if (filled($label) && blank($caption)) aria-label="{{ $label }}" @endif
        >
            @if (filled($caption))
                <caption>{{ $caption }}</caption>
            @endif
            {{ $slot }}
        </table>
    </div>

    @isset($footer)
        <div class="table-bar">{{ $footer }}</div>
    @endisset
</div>
