// Docs site: copy buttons, heading anchors, the "On this page" outline, and the palette's
// theme actions. Everything else is ds.js.
(function () {
  const slug = (text) => text.toLowerCase().normalize("NFD").replace(/[̀-ͯ]/g, "").replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "");

  // ---- copy code -----------------------------------------------------------------
  document.addEventListener("click", async (event) => {
    const button = event.target.closest("[data-docs-copy]");
    if (!button) return;
    const code = button.closest(".docs-code")?.querySelector("pre")?.textContent ?? "";
    try {
      await navigator.clipboard.writeText(code);
      window.toast?.("Copied to clipboard");
    } catch (_) {
      window.toast?.({ message: "Couldn't copy. Select the code and copy it instead.", variant: "danger" });
    }
  });

  // Anything with data-copy-text copies that text (icon tags)
  document.addEventListener("click", async (event) => {
    const el = event.target.closest("[data-copy-text]");
    if (!el) return;
    try {
      await navigator.clipboard.writeText(el.dataset.copyText);
      window.toast?.(`Copied ${el.dataset.copyText}`);
    } catch (_) {}
  });

  // Motion page: play the duration demo
  document.addEventListener("click", (event) => {
    if (!event.target.closest("[data-motion-play]")) return;
    document.querySelector("[data-motion-demo]")?.classList.toggle("is-playing");
  });

  // Swatches copy their token: var(--name)
  document.addEventListener("click", async (event) => {
    const swatch = event.target.closest("[data-copy-token]");
    if (!swatch) return;
    try {
      await navigator.clipboard.writeText(`var(--${swatch.dataset.copyToken})`);
      window.toast?.(`Copied var(--${swatch.dataset.copyToken})`);
    } catch (_) {}
  });

  // ---- palette actions ------------------------------------------------------------
  document.addEventListener("command:run", (event) => {
    const { action } = event.detail;
    if (action === "theme-dark" || action === "theme-light") {
      document.querySelector(`[data-theme-option="${action.slice(6)}"]`)?.click();
    }
  });

  document.addEventListener("DOMContentLoaded", () => {
    // ⌘K on Macs, Ctrl K elsewhere
    if (!/Mac|iPhone|iPad/.test(navigator.platform)) {
      document.querySelectorAll("[data-hotkey-label]").forEach((el) => (el.textContent = "Ctrl K"));
    }

    // Swatch values follow the current color mode
    const showValues = () => document.querySelectorAll("[data-token-value]").forEach((el) => {
      const value = getComputedStyle(document.documentElement).getPropertyValue(`--${el.dataset.tokenValue}`).trim();
      const probe = document.createElement("span");
      probe.style.color = `var(--${el.dataset.tokenValue})`;
      document.body.append(probe);
      const rgb = getComputedStyle(probe).color.match(/\d+(\.\d+)?/g)?.slice(0, 3).map(Number);
      probe.remove();
      el.textContent = rgb ? "#" + rgb.map((n) => Math.round(n).toString(16).padStart(2, "0")).join("") : value;
    });
    showValues();
    new MutationObserver(showValues).observe(document.documentElement, { attributes: true, attributeFilter: ["data-color-mode"] });
    matchMedia("(prefers-color-scheme: dark)").addEventListener("change", showValues);

    // ---- headings: ids, anchors, outline ----------------------------------------------
    const article = document.querySelector("[data-docs-article]");
    const outline = document.querySelector("[data-docs-outline]");
    const list = document.querySelector("[data-docs-outline-list]");
    if (!article || !outline || !list) return;

    const headings = [...article.querySelectorAll(":scope > h2, :scope > h3, :scope > section > :is(h2, h3), :scope > .docs-markdown > :is(h2, h3)")];
    const used = new Set();
    headings.forEach((h) => {
      if (!h.id) {
        let id = slug(h.textContent), n = 2;
        while (used.has(id) || document.getElementById(id)) id = `${slug(h.textContent)}-${n++}`;
        h.id = id;
      }
      used.add(h.id);
      const anchor = document.createElement("a");
      anchor.href = `#${h.id}`;
      anchor.className = "docs-anchor";
      anchor.setAttribute("aria-label", `Link to ${h.textContent}`);
      anchor.textContent = "#";
      h.append(anchor);
    });
    if (headings.length < 2) return;

    const links = new Map();
    headings.forEach((h) => {
      const li = document.createElement("li");
      const a = document.createElement("a");
      a.href = `#${h.id}`;
      a.textContent = h.firstChild.textContent.trim();
      if (h.tagName === "H3") a.className = "is-sub";
      li.append(a);
      list.append(li);
      links.set(h, a);
    });
    outline.hidden = false;

    // Mark the section being read: the last heading above the top fifth of the viewport
    const mark = () => {
      const line = innerHeight * 0.2;
      let current = headings[0];
      for (const h of headings) if (h.getBoundingClientRect().top <= line) current = h;
      if (innerHeight + scrollY >= document.documentElement.scrollHeight - 4) current = headings.at(-1);
      links.forEach((a, h) => a.setAttribute("aria-current", h === current ? "true" : "false"));
    };
    let queued = false;
    addEventListener("scroll", () => { if (!queued) { queued = true; requestAnimationFrame(() => { queued = false; mark(); }); } }, { passive: true });
    mark();
  });
})();
