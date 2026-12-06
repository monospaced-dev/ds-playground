# Banner and Toast

## Which one

| | Banner | Toast |
| --- | --- | --- |
| **For** | Something true about this page, right now | Confirming something that just happened |
| **Lives** | In the page, in the flow of content | Floating, bottom right (bottom center on phones) |
| **Leaves** | When the situation changes, or the person dismisses it | On its own after 5 seconds (10 for danger) |
| **Examples** | "Deposit due Thursday", "Calendar sync stopped" | "Settings saved", "Link copied", "Appointment cancelled · Undo" |

If the person has to do something about it, it's a banner. A toast disappears on its own,
so never put the only copy of important information in one.

## Banner

```blade
<x-ui.banner variant="attention" title="Deposit due Thursday">
    Pay the deposit to keep this booking.
    <x-slot:actions>
        <x-ui.button size="small" variant="primary">Pay $20 deposit</x-ui.button>
    </x-slot:actions>
</x-ui.banner>
```

| Prop | Default | Notes |
| ---- | ------- | ----- |
| `variant` | `info` | `info`, `success`, `attention`, `danger` |
| `title` | | Optional bold first line. Without one, the message reads as the headline |
| `dismissible` | `false` | Adds a close button |
| `dismiss-key` | | Remembers the dismissal in this browser (localStorage). Implies dismissible |
| `full` | `false` | Edge-to-edge strip with no rounded corners, for the top of a page or card |

Slots: default (message), `actions` (small buttons), `icon` (replace the variant icon).

`danger` and `attention` banners have `role="alert"` and interrupt screen readers.
`info` and `success` use `role="status"` and wait their turn. Use `alert` sparingly.

## Toast

Put `<x-ui.toaster />` once in the layout. It renders the live region and the templates.

**From the server**, flash it before redirecting. It shows on the next page:

```php
return back()->with('toast', 'Settings saved');

return back()->with('toast', [
    'message' => 'Booking cancelled',
    'variant' => 'danger',
    'action' => ['label' => 'Undo', 'href' => route('bookings.restore', $booking)],
]);
```

**From JavaScript:**

```js
toast('Link copied');
toast({ message: 'Appointment cancelled', action: { label: 'Undo', onClick: restore } });
toast({ message: 'Couldn’t save', variant: 'danger', duration: 8000 });
```

| Option | Default | Notes |
| ------ | ------- | ----- |
| `message` | required | Past tense, no ending period: "Settings saved" |
| `variant` | `success` | `success`, `info`, `attention`, `danger` |
| `duration` | 5000 (10000 for danger) | Milliseconds. `0` or `Infinity` stays until closed |
| `action` | | `{ label, href }` for a link or `{ label, onClick }` for a button |

### Behavior

- Inverse surface (dark in light mode, raised gray in dark mode), so it reads as floating above the page.
- Enters with a small spring, leaves sliding right.
- A hairline at the bottom drains to show time left. Hovering or focusing the toast pauses it.
- At most three on screen; the oldest leaves first.
- Escape closes the focused toast.
- The region is `aria-live="polite"`. Danger toasts use `role="alert"`.
- With reduced motion, no slide and no timer bar; toasts still leave on time.
