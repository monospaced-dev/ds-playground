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

// ---- dialogs -------------------------------------------------------------------
(function () {
  // Invoker Commands (command / commandfor) are native in current browsers.
  // For older ones, handle the few commands the design system uses.
  const nativeCommands = "command" in HTMLButtonElement.prototype;
  if (!nativeCommands) {
    document.addEventListener("click", (event) => {
      const invoker = event.target.closest("button[commandfor]");
      if (!invoker || invoker.getAttribute("aria-disabled") === "true") return;
      const target = document.getElementById(invoker.getAttribute("commandfor"));
      if (!target) return;
      const command = invoker.getAttribute("command");
      if (command === "show-modal" && !target.open) target.showModal();
      else if (command === "close" && target.open) target.close(invoker.value || "");
      else if (command === "request-close" && target.open) (target.requestClose || target.close).call(target);
      else if (command === "toggle-popover") target.togglePopover();
      else if (command === "show-popover") target.showPopover();
      else if (command === "hide-popover") target.hidePopover();
    });
  }

  // closedby="any": click outside the dialog (on the backdrop) closes it
  if (!("closedBy" in HTMLDialogElement.prototype)) {
    document.addEventListener("click", (event) => {
      const dialog = event.target;
      if (!(dialog instanceof HTMLDialogElement) || !dialog.open) return;
      if (dialog.getAttribute("closedby") !== "any") return;
      const r = dialog.getBoundingClientRect();
      const inside = event.clientX >= r.left && event.clientX <= r.right && event.clientY >= r.top && event.clientY <= r.bottom;
      if (!inside) dialog.close();
    });
    // closedby="none": Escape shouldn't close it either
    document.addEventListener("cancel", (event) => {
      if (event.target instanceof HTMLDialogElement && event.target.getAttribute("closedby") === "none") event.preventDefault();
    }, true);
  }

  // <x-ui.dialog open> opens once the page is ready (e.g. to show validation errors)
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("dialog[data-open]").forEach((dialog) => dialog.showModal());
  });
})();

// ---- menus -----------------------------------------------------------------------
(function () {
  const GAP = 4;
  const EDGE = 8;

  const items = (menu) => [...menu.querySelectorAll('[role="menuitem"]')];
  const enabled = (menu) => items(menu).filter((i) => i.getAttribute("aria-disabled") !== "true");
  const invokerOf = (menu) => menu._invoker || document.querySelector(`[popovertarget="${menu.id}"]`);

  // Mark every menu button for screen readers
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".menu[popover]").forEach((menu) => {
      document.querySelectorAll(`[popovertarget="${menu.id}"]`).forEach((button) => {
        button.setAttribute("aria-haspopup", "menu");
        button.setAttribute("aria-expanded", "false");
        button.setAttribute("aria-controls", menu.id);
        if (!menu.hasAttribute("aria-label") && !menu.hasAttribute("aria-labelledby")) {
          if (!button.id) button.id = `${menu.id}-button`;
          menu.setAttribute("aria-labelledby", button.id);
        }
      });
    });
  });

  // Remember which button opened the menu (one menu can have several buttons)
  document.addEventListener("click", (event) => {
    const button = event.target.closest("[popovertarget]");
    if (!button) return;
    const menu = document.getElementById(button.getAttribute("popovertarget"));
    if (menu && menu.classList.contains("menu")) menu._invoker = button;
  }, true);

  function position(menu) {
    const invoker = invokerOf(menu);
    if (!invoker) return;
    const b = invoker.getBoundingClientRect();
    // offsetWidth/Height ignore the entry animation's scale(0.98), so alignment is exact
    const m = { width: menu.offsetWidth, height: menu.offsetHeight };
    const alignEnd = (menu.dataset.placement || "").endsWith("end");

    let left = alignEnd ? b.right - m.width : b.left;
    left = Math.max(EDGE, Math.min(left, window.innerWidth - m.width - EDGE));

    let top = b.bottom + GAP;
    let flipped = false;
    if (top + m.height > window.innerHeight - EDGE && b.top - GAP - m.height > EDGE) {
      top = b.top - GAP - m.height;
      flipped = true;
    }
    menu.style.left = `${Math.round(left)}px`;
    menu.style.top = `${Math.round(top)}px`;
    menu.style.setProperty("--menu-origin", `${flipped ? "bottom" : "top"} ${alignEnd ? "right" : "left"}`);
    menu.dataset.placement = `${flipped ? "top" : "bottom"}-${alignEnd ? "end" : "start"}`;
  }

  document.addEventListener("toggle", (event) => {
    const menu = event.target;
    if (!(menu instanceof HTMLElement) || !menu.classList.contains("menu")) return;
    const invoker = invokerOf(menu);
    const open = event.newState === "open";
    if (invoker) invoker.setAttribute("aria-expanded", String(open));
    if (open) {
      position(menu);
      enabled(menu)[0]?.focus();
    } else {
      // Keep left/top: the menu is still fading out where it was. Clearing them
      // here made it jump to the top-left corner for the length of the exit.
      // Return focus to the button, unless the person already moved it somewhere useful
      if (invoker && (!document.activeElement || document.activeElement === document.body || menu.contains(document.activeElement))) {
        invoker.focus();
      }
    }
  }, true);

  // Keep it attached to its button while the page scrolls or resizes
  const reposition = () => document.querySelectorAll(".menu:popover-open").forEach(position);
  window.addEventListener("resize", reposition);
  window.addEventListener("scroll", reposition, true);

  // Arrow keys, Home/End and type-to-jump inside an open menu
  document.addEventListener("keydown", (event) => {
    const menu = event.target.closest && event.target.closest(".menu:popover-open");
    if (!menu) return;
    const list = enabled(menu);
    if (!list.length) return;
    const index = list.indexOf(document.activeElement);
    let next = null;

    switch (event.key) {
      case "ArrowDown": next = list[(index + 1) % list.length]; break;
      case "ArrowUp": next = list[(index - 1 + list.length) % list.length]; break;
      case "Home": next = list[0]; break;
      case "End": next = list[list.length - 1]; break;
      case "Tab": menu.hidePopover(); return;
      default:
        if (event.key.length === 1 && /\S/.test(event.key)) {
          const key = event.key.toLowerCase();
          const ordered = [...list.slice(index + 1), ...list.slice(0, index + 1)];
          next = ordered.find((i) => i.textContent.trim().toLowerCase().startsWith(key)) || null;
        }
    }
    if (next) {
      event.preventDefault();
      next.focus();
    }
  });

  // Disabled items do nothing: stop the click before any handler on the item sees it
  document.addEventListener("click", (event) => {
    const item = event.target.closest('.menu [role="menuitem"][aria-disabled="true"]');
    if (!item) return;
    event.preventDefault();
    event.stopPropagation();
  }, true);

  // Choosing an item closes the menu, after the item's own action has run
  document.addEventListener("click", (event) => {
    const item = event.target.closest('.menu [role="menuitem"]');
    if (!item) return;
    const menu = item.closest(".menu");
    setTimeout(() => { if (menu.matches(":popover-open")) menu.hidePopover(); });
  });

  // Hovering an item moves focus to it, so mouse and keyboard never disagree
  document.addEventListener("pointermove", (event) => {
    const item = event.target.closest && event.target.closest('.menu [role="menuitem"]');
    if (item && document.activeElement !== item && item.getAttribute("aria-disabled") !== "true") item.focus({ preventScroll: true });
  });
})();

// ---- tables: row selection ------------------------------------------------------
// <x-ui.table selectable>: checkboxes with data-select-row in each row, one with
// data-select-all in the header. Selected rows get aria-selected; the frame gets
// data-selected so the bulk-action bar shows, with a live count.
(function () {
  function sync(wrap) {
    const rows = [...wrap.querySelectorAll("input[data-select-row]:not(:disabled)")];
    const checked = rows.filter((c) => c.checked);
    rows.forEach((c) => c.closest("tr")?.setAttribute("aria-selected", String(c.checked)));

    const all = wrap.querySelector("input[data-select-all]");
    if (all) {
      all.checked = rows.length > 0 && checked.length === rows.length;
      all.indeterminate = checked.length > 0 && checked.length < rows.length;
    }
    wrap.toggleAttribute("data-selected", checked.length > 0);
    const count = wrap.querySelector("[data-selected-count]");
    if (count) count.textContent = checked.length;
  }

  document.addEventListener("change", (event) => {
    const wrap = event.target.closest("[data-table-select]");
    if (!wrap) return;
    if (event.target.matches("[data-select-all]")) {
      wrap.querySelectorAll("input[data-select-row]:not(:disabled)").forEach((c) => (c.checked = event.target.checked));
    }
    if (event.target.matches("[data-select-all], [data-select-row]")) sync(wrap);
  });

  // Shift-click a row checkbox to select the range from the last one you clicked
  let last = null;
  document.addEventListener("click", (event) => {
    const box = event.target.closest("input[data-select-row]");
    if (!box) return;
    const wrap = box.closest("[data-table-select]");
    if (event.shiftKey && last && last !== box && wrap.contains(last)) {
      const rows = [...wrap.querySelectorAll("input[data-select-row]:not(:disabled)")];
      const [a, b] = [rows.indexOf(last), rows.indexOf(box)].sort((x, y) => x - y);
      rows.slice(a, b + 1).forEach((c) => (c.checked = box.checked));
      sync(wrap);
    }
    last = box;
  });

  // "Clear selection" buttons inside the bulk bar
  document.addEventListener("click", (event) => {
    const clear = event.target.closest("[data-select-clear]");
    if (!clear) return;
    const wrap = clear.closest("[data-table-select]");
    wrap.querySelectorAll("input[data-select-row]").forEach((c) => (c.checked = false));
    sync(wrap);
    wrap.querySelector("input[data-select-all]")?.focus();
  });

  // Browsers restore checkbox state on back/forward; reflect it
  window.addEventListener("pageshow", () => document.querySelectorAll("[data-table-select]").forEach(sync));
})();
