# ds-playground

The demo and test bed for `monospaced/design-system` (linked from `../design-system` as a
Composer path repository, so `vendor/monospaced/design-system` is the live package).

## Design system

- Read `vendor/monospaced/design-system/llms.txt` before building or changing a screen. It
  points to `docs/conventions.md` (house rules) and `docs/components.md` (every component,
  prop and default).
- Each page here demos one component family; each family has a test in `tests/Feature`.
  Component tests render with `Blade::render(...)` and compare flattened HTML.
- When a component in the package changes, rebuild its catalog there:
  `php scripts/build-catalog.php`. `CatalogTest` fails until you do.
- Don't commit `package-lock.json`.
