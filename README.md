# ds-playground

A Laravel app for trying out the **design system** package: every component, in every state,
with copyable Blade snippets.

The components, tokens, CSS, JS and fonts live in the package at `../design-system`
(`monospaced/design-system`). This app installs it from that folder, so changes there show up here
right away.

## Setup (once)

Clone both repos side by side:

    ~/Herd/design-system
    ~/Herd/ds-playground

Then, in `ds-playground`:

    composer install
    php artisan key:generate

and open http://ds-playground.test

## Pages

- `/`         Button playground: change props, see the real Blade component, copy the snippet
- `/forms`    Form playground plus every input state
- `/choices`  Checkbox, radio, toggle and choice groups in every state
- `/feedback` Banners and toasts, including server-flashed toasts
- `/overlays` Dialogs (confirm, form with server validation) and action menus
- `/data`     Badges, avatars, and a sortable, filterable, selectable appointments table
- `/gallery`  Every button variant, size and state
- `/example`  A booking form built only from design system components

## Tests

    php artisan test

`tests/Feature/DesignSystemTest.php` renders every page, checks the accessibility wiring
(labels, ids, ARIA), drives the forms, and checks the package's asset route. It's the
package's test suite in practice.

## What lives here

| Path | What it is |
| ---- | ---------- |
| `resources/views/*.blade.php` | The playground pages |
| `resources/views/components/layout.blade.php` | Page shell: `<x-ui.assets />`, nav, theme switch, `<x-ui.toaster />` |
| `public/css/playground.css` | Styles for these demo pages, built only from design-system tokens |
| `routes/web.php` | The pages and the fake form handlers |
