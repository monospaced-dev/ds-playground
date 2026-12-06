# Checkbox, Radio, Toggle, ChoiceGroup

Real native `<input type="checkbox|radio">` elements, restyled with `appearance: none`.
Keyboard (Tab, Space, arrow keys in radio sets), form submission, `:checked` and screen
readers all work with no JavaScript. The whole row (or card) is the click target.

## Which one

| Use | When |
| --- | ---- |
| **Checkbox** | Independent yes/no choices, or picking any number from a list. Also "I agree" |
| **Radio** | Exactly one from a small set (2–6) where seeing every option helps. Use Select for longer lists |
| **Toggle** | A setting that takes effect immediately (notification preferences). In a form that gets submitted, a checkbox is usually clearer, because a switch implies "this already happened" |

## On their own

```blade
<x-ui.checkbox name="policy" label="I agree to the 24-hour cancellation policy" />
<x-ui.toggle name="reminders" label="Text me a reminder the day before" checked />
```

Standalone choices show their own hint and error, read from `$errors` by `name` like FormControl.

## In a group

```blade
<x-ui.choice-group label="Stylist" name="stylist" layout="cards" :selected="$booking->stylist">
    <x-ui.radio card value="Ana" label="Ana Reyes" hint="Color specialist" aside="From $65" />
    <x-ui.radio card value="Leo" label="Leo Park" hint="Cuts and fades" aside="From $40" />
</x-ui.choice-group>

<x-ui.choice-group label="Add-ons" name="addons" optional layout="inline">
    <x-ui.checkbox value="gloss" label="Gloss" />
    <x-ui.checkbox value="trim" label="Bang trim" />
</x-ui.choice-group>
```

The group is a `<fieldset>` with a `<legend>`, so screen readers announce "Stylist, group"
before each option. Options get their name from the group through `@aware`:

- Checkbox and toggle groups submit an array (`addons[]`) automatically.
- Ids are generated per option: `stylist-ana`, `addons-gloss`.
- `selected` sets the defaults; after a failed submit, `old()` input wins.
- The group shows one hint (under the legend) and one error (at the bottom).
- `disabled` on the group disables every option natively.

### Group props

| Prop | Default | Notes |
| ---- | ------- | ----- |
| `label` | required | The legend |
| `name` | | Shared by all options |
| `selected` | | A value (radios) or array (checkboxes, toggles) |
| `hint`, `error`, `optional`, `required`, `disabled` | | Same as FormControl |
| `layout` | `stack` | `stack`, `inline` (short options in a row), `cards` (grid of tiles), `list` (settings rows with dividers) |

### Option props

| Prop | Notes |
| ---- | ----- |
| `label` | Sentence case, no ending period |
| `hint` | One line of detail under the label |
| `value` | Required in groups. Defaults to `1` for a standalone checkbox or toggle |
| `checked` | Standalone only; in a group use the group's `selected` |
| `card` | Render as a tile. Use when options need a sentence of detail |
| `aside` | Right-aligned detail such as a price or duration. Tabular numerals |
| `align="end"` | Control after the text. Use for toggles in settings lists |
| `indeterminate` | Checkbox only: the "some selected" dash |

## Motion

- Check mark draws in left to right (`clip-path`, 200ms ease-out).
- Radio dot and toggle thumb use the spring curve, a small overshoot that makes them feel physical.
- Toggle thumb stretches 3px while pressed, like iOS.
- Checkbox and radio press down to 92%.
- All of it respects `prefers-reduced-motion` through the duration tokens.

## Accessibility notes

- Each input is named by its label only (`aria-labelledby`), and the hint and error are
  linked with `aria-describedby`. That way the error isn't read as part of the name.
- Toggles have `role="switch"`, so screen readers say "on/off" instead of "checked".
- Indeterminate is a DOM property, not an attribute, so `ds.js` sets it from `data-indeterminate`.
- The cancellation-policy checkbox uses Laravel's `accepted` rule.
