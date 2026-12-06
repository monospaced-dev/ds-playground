# ds-playground

A Laravel app for trying out the design system's Button component.

## Setup (once, in Herd's terminal or any terminal with Herd's PHP)

    cd ~/Herd/ds-playground
    composer install
    php artisan key:generate

Then open http://ds-playground.test

## Pages

- `/`        Button playground: change props, see the real Blade component, copy the snippet
- `/forms`   Form playground plus every input state
- `/choices` Checkbox, radio, toggle and choice groups in every state
- `/feedback` Banners and toasts, including server-flashed toasts
- `/overlays` Dialogs (confirm, form with server validation) and action menus
- `/data` Badges, avatars, and a sortable, filterable, selectable appointments table
- `/gallery` Every variant, size and state; hover, press and Tab are real
- `/example` A booking form showing the loading state on submit and validation errors

## Where things live

| Path | What it is |
| ---- | ---------- |
| `public/css/tokens.css` | Design tokens: color (light/dark), type, spacing, radius, shadow, motion |
| `public/css/button.css` | Button styles, shared with the React package |
| `public/css/form.css` | FormControl, TextInput, Select, Textarea styles |
| `public/css/choice.css` | Checkbox, Radio, Toggle, ChoiceGroup styles |
| `public/css/feedback.css` | Banner and Toast styles |
| `public/css/overlay.css` | Dialog and Menu styles |
| `public/css/data.css` | Badge, Avatar and Table styles |
| `public/css/playground.css` | Styles for these demo pages, built only from tokens |
| `public/js/ds.js` | Theme switcher, loading-on-submit, copy buttons, banner dismiss, `toast()`, dialog and menu behavior, table selection. No build step |
| `public/fonts/` | Self-hosted Geist and Geist Mono |
| `resources/views/components/ui/` | `x-ui.button`, `x-ui.icon-button`, `x-ui.spinner`, `x-ui.form-control`, `x-ui.text-input`, `x-ui.select`, `x-ui.textarea`, `x-ui.checkbox`, `x-ui.radio`, `x-ui.toggle`, `x-ui.choice-group`, `x-ui.banner`, `x-ui.toaster`, `x-ui.dialog`, `x-ui.menu`, `x-ui.menu-item`, `x-ui.menu-divider`, `x-ui.menu-heading`, `x-ui.badge`, `x-ui.avatar`, `x-ui.avatar-stack`, `x-ui.table`, `x-ui.th` |
| `app/Support/FormField.php` | Shared id and error logic for the form components |
| `docs/form-control.md` | Form component spec and usage |
| `docs/choices.md` | Checkbox, radio and toggle spec and usage |
| `docs/feedback.md` | Banner and toast spec and usage |
| `docs/overlays.md` | Dialog and menu spec and usage |
| `docs/data-display.md` | Table, badge and avatar spec and usage |
| `resources/views/components/icon/` | Small 16px stroke icons used in the demos |
| `resources/views/components/layout.blade.php` | Page shell: header, nav, theme switch |
| `routes/web.php` | The pages, the fake booking POST and the toast demo POST |
| `tests/Feature/DesignSystemTest.php` | Renders every page and drives the forms. Run `php artisan test` |

No Vite or npm is needed: CSS and JS are served straight from `public/`.
Sessions and cache use files, so no database is needed either.
