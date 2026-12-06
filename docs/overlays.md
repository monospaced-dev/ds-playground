# Dialog and Menu

Both are built on the browser's top layer:

- **Dialog** is a native `<dialog>` opened with `showModal()`.
- **Menu** is an element with the `popover` attribute.

So the browser does the hard parts: they render above everything (no z-index), Escape closes them,
focus moves in when they open and back to the button when they close, and the rest of the
page can't be clicked or tabbed to while a dialog is open.

Buttons open them with attributes, no JavaScript of your own:

| Opens | Attribute on the button |
| ----- | ----------------------- |
| a dialog | `command="show-modal" commandfor="dialog-id"` |
| closes a dialog | `command="close" commandfor="dialog-id"` |
| a menu | `popovertarget="menu-id"` |

`command`/`commandfor` are the Invoker Commands API. `ds.js` fills them in for browsers that
don't support them yet, along with `closedby` (click outside to close).

## Dialog

```blade
<x-ui.button variant="danger" command="show-modal" commandfor="cancel-appointment">Cancel appointment</x-ui.button>

<x-ui.dialog id="cancel-appointment" tone="danger" size="small"
    title="Cancel this appointment?"
    description="Maria will get a cancellation email and the time goes back on the calendar.">
    <x-slot:footer>
        <x-ui.button command="close" commandfor="cancel-appointment" autofocus>Keep appointment</x-ui.button>
        <form method="POST" action="{{ route('appointments.cancel', $appointment) }}">
            @csrf
            <x-ui.button variant="danger" type="submit">Cancel appointment</x-ui.button>
        </form>
    </x-slot:footer>
</x-ui.dialog>
```

| Prop | Default | Notes |
| ---- | ------- | ----- |
| `id` | required | What buttons point at |
| `title` | required | The heading; also the dialog's accessible name |
| `description` | | One line under the title; also read by screen readers |
| `size` | `medium` | `small` (400px), `medium` (480px), `large` (640px) |
| `tone` | `default` | `danger` adds a warning icon. Pair it with a danger button |
| `dismissible` | `true` | Close button, Escape and clicking outside. `false` leaves only the footer |
| `open` | `false` | Open on page load. Use it to reopen a form dialog after failed validation |

### Patterns

- **Confirm before destroying.** Title is the question ("Cancel this appointment?"), the danger button
  repeats the verb ("Cancel appointment"), the safe button says what staying means ("Keep appointment").
  Put `autofocus` on the safe button, so a stray Enter doesn't destroy anything.
- **Forms in a dialog.** Put the `<form id="...">` in the body and the submit button in the footer
  with `form="..."`. On validation errors, reopen it with `:open="$errors->hasAny([...])"`.
- **Phones.** Below 640px a dialog becomes a bottom sheet with full-width footer buttons.

## Menu

```blade
<x-ui.icon-button variant="ghost" aria-label="Actions for Maria Lopez" popovertarget="appt-42-menu">
    <x-icon.dots />
</x-ui.icon-button>

<x-ui.menu id="appt-42-menu" label="Actions for Maria Lopez" placement="bottom-end">
    <x-ui.menu-item command="show-modal" commandfor="reschedule">
        <x-slot:icon><x-icon.calendar /></x-slot:icon>
        Reschedule
    </x-ui.menu-item>
    <x-ui.menu-item onclick="toast('Link copied')" hint="⌘C">Copy booking link</x-ui.menu-item>
    <x-ui.menu-divider />
    <x-ui.menu-item danger command="show-modal" commandfor="cancel-appointment">Cancel appointment</x-ui.menu-item>
</x-ui.menu>
```

| Component | Props |
| --------- | ----- |
| `x-ui.menu` | `id` (required), `label` (accessible name; defaults to the button's text), `placement` (`bottom-start`, `bottom-end`) |
| `x-ui.menu-item` | `href` (makes it a link), `hint` (shortcut or detail), `danger`, `disabled`; `icon` slot |
| `x-ui.menu-divider` | |
| `x-ui.menu-heading` | slot is the label |

Any other attribute on a menu item goes on the element, so it can open a dialog (`command`),
submit a form (`type="submit" form="..."`), or run a script (`onclick`).

### Behavior (ds.js)

- Positions itself under its button, flipping above when there's no room, and stays attached on scroll.
- Focus goes to the first item. Arrow keys move, Home/End jump, a letter jumps to the next item starting
  with it, Tab or Escape closes and focus returns to the button.
- Hovering moves focus too, so mouse and keyboard never point at different items.
- Choosing an item closes the menu after the item's action runs. Disabled items stay focusable
  (screen readers can find them) but do nothing.
- The button gets `aria-haspopup="menu"`, `aria-expanded` and `aria-controls`.

## Motion

Both animate in and out with `@starting-style` and `transition-behavior: allow-discrete`:
dialogs rise 8px and fade with the backdrop, menus scale from their button's corner. Browsers
without these features just show and hide. Reduced motion turns the transitions off.
