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

// ---- banners: dismiss, optionally remembered per browser ---------------------
(function () {
  const storageKey = (key) => `banner-dismissed:${key}`;

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".banner[data-dismiss-key]").forEach((banner) => {
      try {
        if (localStorage.getItem(storageKey(banner.dataset.dismissKey))) banner.remove();
      } catch (_) {}
    });
  });

  document.addEventListener("click", (event) => {
    const button = event.target.closest('[data-dismiss="banner"]');
    if (!button) return;
    const banner = button.closest(".banner");
    if (!banner) return;
    if (banner.dataset.dismissKey) {
      try { localStorage.setItem(storageKey(banner.dataset.dismissKey), "1"); } catch (_) {}
    }
    const done = () => banner.remove();
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return done();
    banner.setAttribute("data-dismissing", "");
    banner.addEventListener("animationend", done, { once: true });
  });
})();

// ---- toasts ------------------------------------------------------------------
// toast("Saved") or toast({ message, variant, duration, action: { label, href | onClick } })
(function () {
  const MAX_VISIBLE = 3;

  function iconFor(variant) {
    const holder = document.getElementById("toast-icons");
    const icon = holder && holder.content.querySelector(`[data-variant="${variant}"] svg`);
    return icon ? icon.cloneNode(true) : null;
  }

  function dismiss(el) {
    if (!el.isConnected || el.hasAttribute("data-leaving")) return;
    clearTimeout(el._timer);
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return el.remove();
    el.setAttribute("data-leaving", "");
    el.addEventListener("animationend", () => el.remove(), { once: true });
  }

  // Timer that pauses while the pointer or keyboard focus is on the toast
  function startTimer(el, duration) {
    let remaining = duration;
    let startedAt = Date.now();
    const run = () => { startedAt = Date.now(); el._timer = setTimeout(() => dismiss(el), remaining); };
    const pause = () => { clearTimeout(el._timer); remaining -= Date.now() - startedAt; };
    el.addEventListener("mouseenter", pause);
    el.addEventListener("mouseleave", run);
    el.addEventListener("focusin", pause);
    el.addEventListener("focusout", (e) => { if (!el.contains(e.relatedTarget)) run(); });
    run();
  }

  function toast(input) {
    const options = typeof input === "string" ? { message: input } : { ...input };
    const variant = options.variant || "success";
    const duration = options.duration ?? (variant === "danger" ? 10000 : 5000);

    const region = document.getElementById("toaster");
    const template = document.getElementById("toast-template");
    if (!region || !template) return console.warn("toast(): add <x-ui.toaster /> to the layout");

    const el = template.content.firstElementChild.cloneNode(true);
    el.classList.add(`toast--${variant}`);
    if (variant === "danger") el.setAttribute("role", "alert");
    el.style.setProperty("--toast-duration", `${duration}ms`);
    el.querySelector(".toast__message").textContent = options.message;

    const icon = iconFor(variant);
    if (icon) el.querySelector(".toast__icon").appendChild(icon);

    const actionButton = el.querySelector(".toast__action");
    if (options.action && options.action.label) {
      let action = actionButton;
      if (options.action.href) {
        // A link that looks like the button
        action = document.createElement("a");
        action.className = actionButton.className;
        action.innerHTML = actionButton.innerHTML;
        action.href = options.action.href;
        actionButton.replaceWith(action);
      } else {
        action.hidden = false;
        action.addEventListener("click", () => { options.action.onClick?.(); dismiss(el); });
      }
      action.querySelector(".btn__label").textContent = options.action.label;
    } else {
      actionButton.remove();
    }

    el.querySelector(".toast__close").addEventListener("click", () => dismiss(el));
    el.addEventListener("keydown", (e) => { if (e.key === "Escape") dismiss(el); });

    region.appendChild(el);

    // Keep the stack short: the oldest goes first
    const live = [...region.querySelectorAll(".toast:not([data-leaving])")];
    live.slice(0, Math.max(0, live.length - MAX_VISIBLE)).forEach(dismiss);

    if (duration > 0 && duration !== Infinity) startTimer(el, duration);
    else el.querySelector(".toast__timer")?.remove();
    return el;
  }

  window.toast = toast;

  // Toasts flashed by the server (session('toast')) show once the page is ready
  document.addEventListener("DOMContentLoaded", () => {
    const data = document.getElementById("toast-initial");
    if (!data) return;
    try { JSON.parse(data.textContent).forEach((t) => toast(t)); } catch (_) {}
  });
})();
