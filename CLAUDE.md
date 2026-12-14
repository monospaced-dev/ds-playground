# ds-playground

The docs site and test bed for `monospaced/design-system` (linked from `../design-system` as a
Composer path repository, so `vendor/monospaced/design-system` is the live package).

## Design system

- Read `vendor/monospaced/design-system/llms.txt` before building or changing a screen. It
  points to `docs/conventions.md` (house rules) and `docs/components.md` (every component,
  prop and default).
- Component tests in `tests/Feature` render with `Blade::render(...)` and compare flattened
  HTML. When a test needs a request (errors and old input, flashed toasts, query strings),
  register a small route in the test, as `ComponentStateTest::page()` does.
- When a component in the package changes, rebuild its catalog there:
  `php scripts/build-catalog.php`. `CatalogTest` fails until you do.
- Don't commit `package-lock.json`.

## Docs site (/docs)

- Pages are listed in `config/docs.php` (sidebar order, search, previous/next). Each is
  `resources/views/docs/pages/{slug}.blade.php`, wrapped in `<x-docs.layout :page="$page">`.
- Live examples are files in `resources/views/docs/examples/{component}/{name}.blade.php`,
  shown with `<x-docs.example file="component.name" heading="…" />`: the same file is the
  preview and the code, so keep examples readable as code people will copy.
- Props tables come from the component's own notes: `<x-docs.props of="button" />`. If a prop
  has no description, fix the component's header comment in the package, not the page.
- Don't give the example wrapper (or any component around examples) `name`, `title`, `label`
  or other props the design system reads with @aware: they leak into the fields inside.
- Check accessibility claims on a page against the component's code before writing them.
- `DocsTest` renders every registered page.
