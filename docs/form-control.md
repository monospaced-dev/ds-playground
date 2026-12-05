# FormControl, TextInput, Select, Textarea

FormControl is the unit every form field is built from: a label, one input, an optional hint
and a validation message. The input inside reads `name`, `id`, `hint`, `error`, `required` and
`disabled` from the FormControl around it (Blade's `@aware`), so ids, `for`, `aria-describedby`
and `aria-invalid` always line up without wiring them by hand.

```blade
<x-ui.form-control label="Email" name="email" hint="The confirmation goes here.">
    <x-ui.text-input type="email" autocomplete="email" placeholder="maria@example.com">
        <x-slot:leading><x-icon.mail /></x-slot:leading>
    </x-ui.text-input>
</x-ui.form-control>
```

## What it does for you

| Concern | Handled by |
| ------- | ---------- |
| `id` | From `name` (`contact[email]` becomes `contact-email`), or pass `id` |
| Label `for` | Points at that id |
| Validation message | Read from `$errors` using the same key as `old()` (`contact.email`) |
| `aria-describedby` | Hint id and error id, whichever are shown |
| `aria-invalid` | Set when there's an error |
| Previous input | `old()` after a failed validation; never for passwords |

The id/error logic lives in `App\Support\FormField`, used by both the FormControl and the inputs.

## FormControl props

| Prop | Default | Notes |
| ---- | ------- | ----- |
| `label` | required | Short noun phrase, sentence case, no colon |
| `name` | | Field name; drives id, `old()` and the error lookup |
| `id` | from `name` | Override when two fields share a name |
| `hint` | | One sentence explaining format or purpose. Ends with a period |
| `error` | `null` | `null` reads `$errors`, a string shows that message, `false` never shows one |
| `optional` | `false` | Shows an "Optional" tag |
| `required` | `false` | Passed to the input. No visual marker |
| `disabled` | `false` | Passed to the input, dims the label |

**Mark optional fields, not required ones.** In booking forms most fields are required, so
asterisks on every label are noise. "Optional" on the few exceptions says the same thing.

## Inputs

| Component | Props | Slots |
| --------- | ----- | ----- |
| `x-ui.text-input` | `type`, `size` (small, medium, large), `value` | `leading`, `trailing` |
| `x-ui.select` | `options` (array or list), `value`, `placeholder`, `size` | default slot for custom `<option>`s |
| `x-ui.textarea` | `rows` (minimum lines), `value` | |

Any other attribute (`placeholder`, `autocomplete`, `inputmode`, `min`, `maxlength`...) goes on the
native element. `class` and `style` go on the visible box.

All three work on their own too. Give them an `aria-label` when there's no visible label:

```blade
<x-ui.text-input type="search" size="small" name="q" aria-label="Search appointments">
    <x-slot:leading><x-icon.search /></x-slot:leading>
</x-ui.text-input>
```

## States

| State | Treatment |
| ----- | --------- |
| Rest | Control background, hairline ring (`shadow-xs`) |
| Hover | Ring steps up to `borderColor-default` |
| Focus | 1px primary ring plus a 4px soft halo, on the whole box including icons |
| Invalid | Red ring; red ring and red halo when focused; message with icon below |
| Disabled | Muted background and text, `not-allowed` cursor, label dimmed |

## Content

- **Labels**: "Client name", not "Name:" or "Enter client name".
- **Placeholders**: an example of a valid value ("maria@example.com"), never the instructions.
  Placeholders disappear as you type, so anything the user must remember goes in the hint.
- **Errors**: say what to do, not what went wrong. "Enter an email address like name@example.com.",
  not "Invalid email". Write them in the validation messages so every form gets them.

## Implementation notes

- Native `<select>`, styled. It gets the OS picker on phones and full keyboard support for free.
- Textarea grows with its content where `field-sizing: content` is supported, and is resizable elsewhere.
- `large` uses 16px text, which also stops iOS Safari zooming in on focus. Use it on mobile forms.
- `color-scheme` in tokens.css makes native date pickers and select menus follow light/dark mode.
- Clicking anywhere in the box (an icon, the padding) focuses the field (`ds.js`).
