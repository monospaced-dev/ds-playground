// Small progressive-enhancement helpers for the playground. No build step.

// ---- theme: light | dark | system -----------------------------------------
(function () {
  const KEY = "color-mode";
  const html = document.documentElement;

  function apply(mode) {
    if (mode === "light" || mode === "dark") html.setAttribute("data-color-mode", mode);
    else html.removeAttribute("data-color-mode"); // system: tokens.css follows prefers-color-scheme
    document.querySelectorAll("[data-theme-option]").forEach((btn) => {
      btn.setAttribute("aria-pressed", String(btn.dataset.themeOption === mode));
    });
  }

  let saved = "system";
  try { saved = localStorage.getItem(KEY) || "system"; } catch (_) {}

  document.addEventListener("DOMContentLoaded", () => {
    apply(saved);
    document.querySelectorAll("[data-theme-option]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const mode = btn.dataset.themeOption;
        try { localStorage.setItem(KEY, mode); } catch (_) {}
        apply(mode);
      });
    });
  });
})();

// ---- loading on submit --------------------------------------------------
// <form data-loading-on-submit> puts the submit button that was clicked into
// its loading state, the same markup x-ui.button renders with :loading="true".
document.addEventListener("submit", (event) => {
  const form = event.target;
  if (!form.matches("[data-loading-on-submit]")) return;

  if (form.dataset.submitting === "true") { event.preventDefault(); return; }
  form.dataset.submitting = "true";

  const button = event.submitter || form.querySelector('button[type="submit"]');
  if (!button || !button.classList.contains("btn")) return;

  button.dataset.jsLoading = "true";
  button.setAttribute("aria-busy", "true");
  button.setAttribute("aria-disabled", "true");
  const template = document.getElementById("btn-spinner-template");
  if (template && !button.querySelector(".btn__spinner")) {
    button.appendChild(template.content.cloneNode(true));
  }
});

// Back/forward cache can restore a page mid-submit; reset it.
window.addEventListener("pageshow", () => {
  document.querySelectorAll("form[data-submitting]").forEach((f) => delete f.dataset.submitting);
  document.querySelectorAll(".btn[data-js-loading]").forEach((b) => {
    b.removeAttribute("aria-busy");
    b.removeAttribute("aria-disabled");
    b.removeAttribute("data-js-loading");
    b.querySelector(".btn__spinner")?.remove();
  });
});

// ---- copy buttons --------------------------------------------------------
document.addEventListener("click", async (event) => {
  const button = event.target.closest("[data-copy-target]");
  if (!button) return;
  const source = document.getElementById(button.dataset.copyTarget);
  if (!source) return;
  try {
    await navigator.clipboard.writeText(source.textContent);
    const label = button.querySelector(".btn__label");
    const original = label.textContent;
    label.textContent = "Copied";
    setTimeout(() => (label.textContent = original), 1400);
  } catch (_) {}
});

// ---- inputs: clicking the box (an icon, the padding) focuses the field -----
document.addEventListener("mousedown", (event) => {
  const box = event.target.closest(".text-input");
  if (!box || event.target.closest(".text-input__field, button, a")) return;
  const field = box.querySelector(".text-input__field");
  if (!field || field.disabled) return;
  event.preventDefault();
  field.focus();
  if (field.tagName === "SELECT" && typeof field.showPicker === "function") {
    try { field.showPicker(); } catch (_) {}
  }
});

// ---- checkboxes: "indeterminate" is a property, not an attribute ----------
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("input[data-indeterminate]").forEach((el) => (el.indeterminate = true));
});
