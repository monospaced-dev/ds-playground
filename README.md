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
- `/gallery` Every variant, size and state; hover, press and Tab are real
- `/example` A booking form showing the loading state on submit and validation errors

## Where things live

| Path | What it is |
| ---- | ---------- |
| `public/css/tokens.css` | Design tokens: color (light/dark), type, spacing, radius, shadow, motion |
| `public/css/button.css` | Button styles, shared with the React package |
| `public/css/form.css` | FormControl, TextInput, Select, Textarea styles |
| `public/css/choice.css` | Checkbox, Radio, Toggle, ChoiceGroup styles |
| `public/css/playground.css` | Styles for these demo pages, built only from tokens |
| `public/js/ds.js` | Theme switcher, loading-on-submit, copy buttons. No build step |
| `public/fonts/` | Self-hosted Geist and Geist Mono |
| `resources/views/components/ui/` | `x-ui.button`, `x-ui.icon-button`, `x-ui.spinner`, `x-ui.form-control`, `x-ui.text-input`, `x-ui.select`, `x-ui.textarea`, `x-ui.checkbox`, `x-ui.radio`, `x-ui.toggle`, `x-ui.choice-group` |
| `app/Support/FormField.php` | Shared id and error logic for the form components |
| `docs/form-control.md` | Form component spec and usage |
| `docs/choices.md` | Checkbox, radio and toggle spec and usage |
| `resources/views/components/icon/` | Small 16px stroke icons used in the demos |
| `resources/views/components/layout.blade.php` | Page shell: header, nav, theme switch |
| `routes/web.php` | The three pages and the fake booking POST |

No Vite or npm is needed: CSS and JS are served straight from `public/`.
Sessions and cache use files, so no database is needed either.
