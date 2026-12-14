# ds-playground

The docs site for the **Monospaced design system**: every component with live examples,
copyable Blade, props tables and accessibility notes, plus the foundations (color, type,
spacing, motion, icons, statuses) and a few full example screens.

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

and open http://ds-playground.test (it goes to `/docs`).

## Adding or changing a page

| Path | What it is |
| ---- | ---------- |
| `config/docs.php` | Every page, in sidebar order: title, description, the component it documents, search keywords |
| `resources/views/docs/pages/{slug}.blade.php` | A page, wrapped in `<x-docs.layout :page="$page">` |
| `resources/views/docs/examples/{component}/{name}.blade.php` | A live example: rendered as the preview and shown as the code |
| `resources/views/components/docs/` | `x-docs.layout`, `x-docs.example`, `x-docs.code`, `x-docs.props` |
| `app/Docs/` | The page registry, the code highlighter, and markdown from the package |
| `public/css/docs.css`, `public/js/docs.js` | The site's own layout, code blocks, outline and copy buttons |
| `routes/web.php` | The docs routes, and the two endpoints the examples call (client search, uploads) |

Props tables are read from each component's header comment in the package
(`Monospaced\DesignSystem\Catalog`), so to describe a prop, document it there.

## Tests

    php artisan test

- `DocsTest` renders every page in `config/docs.php`.
- The component tests (`ComponentStateTest`, `CalendarTest`, `ComboboxTest`, …) render the
  package's components and check their markup, accessibility wiring, validation errors and
  old input. They're the package's test suite in practice.
- `CatalogTest` fails when the package's `docs/components.md` is out of date.
