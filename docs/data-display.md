# Table, Badge, Avatar

## Badge

```blade
<x-ui.badge variant="success" dot>Confirmed</x-ui.badge>
<x-ui.badge solid>3</x-ui.badge>
```

| Prop | Default | Notes |
| ---- | ------- | ----- |
| `variant` | `neutral` | `neutral`, `primary`, `success`, `attention`, `danger`, `info` |
| `dot` | `false` | A small colored dot; status lists scan faster with it |
| `size` | `medium` | `medium` (20px), `large` (24px) |
| `solid` | `false` | Filled with the primary color, for the one count that must catch the eye |

One or two words. The word carries the meaning; color only helps it read faster, so it never
has to be the only signal (colorblind users, printouts).

Status mapping used in the playground: confirmed = success, pending = attention,
completed = neutral, cancelled and no-show = danger.

## Avatar

```blade
<x-ui.avatar name="Maria Lopez" />
<x-ui.avatar name="Ana Reyes" src="{{ $stylist->photo_url }}" size="large" status="available" />
<x-ui.avatar name="Downtown Studio" square />
<x-ui.avatar-stack :names="$booking->staff->pluck('name')" max="3" size="small" />
```

| Prop | Default | Notes |
| ---- | ------- | ----- |
| `name` | required | Initials (first + last), the tint, and the accessible name |
| `src` | | Photo; if it fails to load, the initials show instead |
| `size` | `medium` | `xsmall` 20, `small` 24, `medium` 32, `large` 40, `xlarge` 56 |
| `square` | `false` | Rounded square for businesses, teams and places. Circles are people |
| `status` | | `available`, `busy`, `away`, `offline`: a dot in the corner, included in the name |
| `decorative` | `false` | Hide from screen readers when the name is written right next to it |

The tint comes from a hash of the name, so Maria is the same color in every list, on every page.

## Table

A real `<table>` in a bordered frame. You write normal `<thead>`, `<tbody>`, `<tr>` and `<td>`;
the component adds the frame, horizontal scrolling with edge shadows, and the toolbars.

```blade
<x-ui.table label="Appointments" hover selectable>
    <x-slot:header>
        <h2 class="table-bar__title">Appointments</h2>
        <span class="table-bar__spacer"></span>
        <x-ui.button variant="primary" size="small">New appointment</x-ui.button>
    </x-slot:header>

    <x-slot:bulk>
        <x-ui.button size="small">Send reminders</x-ui.button>
        <x-ui.button size="small" variant="ghost" data-select-clear>Clear</x-ui.button>
    </x-slot:bulk>

    <thead>
        <tr>
            <th scope="col" class="is-shrink"><input type="checkbox" class="checkbox" data-select-all aria-label="Select all"></th>
            <x-ui.th sort="client">Client</x-ui.th>
            <x-ui.th sort="when" default>When</x-ui.th>
            <x-ui.th sort="price" numeric>Price</x-ui.th>
        </tr>
    </thead>
    <tbody>
        @foreach ($appointments as $a)
            <tr>
                <td class="is-shrink"><input type="checkbox" class="checkbox" data-select-row name="ids[]" value="{{ $a->id }}" aria-label="Select {{ $a->client }}"></td>
                <td>...</td>
                <td>{{ $a->starts_at->format('D, M j') }}</td>
                <td class="is-numeric">${{ number_format($a->price, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</x-ui.table>
```

### Table props

| Prop | Notes |
| ---- | ----- |
| `label` | Accessible name. Use `caption` instead to show it above the rows |
| `density` | `default` or `compact` |
| `hover` | Highlight the row under the pointer |
| `sticky` | Header row stays put; the frame scrolls (max height from `--table-max-height`, 480px) |
| `selectable` | Wires up `data-select-all` / `data-select-row` checkboxes and the `bulk` slot |

Slots: `header` (toolbar above), `bulk` (replaces the toolbar while rows are selected; a live
"N selected" count is added for you), `footer` (counts, totals, pagination).

### Sorting: x-ui.th

`<x-ui.th sort="price" numeric>` renders a link that sorts on the server through
`?sort=price&dir=asc`, flips direction on the next click, keeps other query parameters
(filters, density), and sets `aria-sort` so screen readers announce the current order.
`default` marks the column used when the URL has no sort. Your controller reads
`request('sort')` and `request('dir')`, and should only accept known column names.

### Cell helpers

| Class | Does |
| ----- | ---- |
| `is-numeric` | Right-aligned, tabular figures: digits line up down the column |
| `is-shrink` | As narrow as its content (checkboxes, actions) |
| `is-muted` | Secondary text color |
| `cell-entity` (+ `__text`, `__name`, `__meta`) | Avatar, name and a muted second line |

### Selection (ds.js)

- Select all, with a "mixed" state when only some rows are checked.
- Shift-click selects a range.
- Selected rows get `aria-selected="true"` and a tint.
- `data-select-clear` buttons clear it and move focus back to "select all".
- Checkboxes are a real form field (`name="ids[]"`), so a bulk form can submit them.

### Empty state

Keep the headers and put one full-width row in the body: what's missing, why, and a way forward.

```blade
@forelse ($rows as $row) ... @empty
    <tr class="table-empty"><td colspan="8">
        <p class="table-empty__title">No no-show appointments</p>
        <p class="table-empty__body">Nothing matches this filter.</p>
        <x-ui.button size="small" href="{{ route('data') }}">Show all appointments</x-ui.button>
    </td></tr>
@endforelse
```
