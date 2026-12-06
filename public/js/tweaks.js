// Tweaks panel for the playground: adjust design tokens live and copy the result.
//
// How it works: on load it reads each token's real value from the design system's CSS,
// once for light mode and once for dark. Every control change rebuilds one <style>
// element appended after the package's stylesheets, overriding only what changed.
// Settings persist in localStorage; "Copy CSS" and "Copy tokens" export the overrides.

(function () {
  const KEY = "ds-tweaks";
  const DEFAULTS = {
    primary: null,        // hex, or null to keep the design system's #1C0221
    radius: 100,          // % of the token values
    pill: false,          // fully rounded buttons and inputs
    textSize: 16,         // px; the type scale is in rem, so this scales all of it
    density: 100,         // % of spacing and control heights
    shadow: 100,          // % of shadow opacity
    motion: 100,          // % of animation durations; 0 turns motion off
    font: "geist",        // geist | inter | system
    // badge | dot | edge (a pattern, not a token); defaults to the app's config
    statusStyle: document.documentElement.dataset.statusStyleDefault || "badge",
  };

  const RADII = ["radius-small", "radius-medium", "radius-large", "radius-xlarge"];
  const SPACES = Array.from({ length: 10 }, (_, i) => `space-${i + 1}`);
  const CONTROLS = ["control-small-height", "control-medium-height", "control-large-height", "control-paddingInline"];
  const SHADOWS = ["shadow-xs", "shadow-sm", "shadow-md", "shadow-lg", "shadow-inset-highlight"];
  const DURATIONS = ["duration-instant", "duration-fast", "duration-base", "duration-slow"];
  const FONTS = {
    geist: '"Geist", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif',
    inter: '"Inter", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif',
    system: 'ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
  };

  let state = load();
  let original = null; // { light: {token: value}, dark: {...} }

  function load() {
    try { return { ...DEFAULTS, ...JSON.parse(localStorage.getItem(KEY) || "{}") }; } catch (_) { return { ...DEFAULTS }; }
  }
  function save() {
    try { localStorage.setItem(KEY, JSON.stringify(state)); } catch (_) {}
  }

  // ---- read the design system's values -----------------------------------------------

  function readOriginal() {
    const html = document.documentElement;
    const style = document.getElementById("tweaks-style");
    const before = html.getAttribute("data-color-mode");
    if (style) style.disabled = true;
    const names = [...RADII, ...SPACES, ...CONTROLS, ...SHADOWS, ...DURATIONS];
    const out = {};
    for (const mode of ["light", "dark"]) {
      html.setAttribute("data-color-mode", mode);
      const cs = getComputedStyle(html);
      out[mode] = Object.fromEntries(names.map((n) => [n, cs.getPropertyValue(`--${n}`).trim()]));
    }
    if (before) html.setAttribute("data-color-mode", before); else html.removeAttribute("data-color-mode");
    if (style) style.disabled = false;
    return out;
  }

  // "0.25rem" * 1.5 -> "0.375rem", keeping the unit
  function scale(value, factor) {
    const m = String(value).match(/^(-?[\d.]+)([a-z%]*)$/);
    if (!m) return value;
    const n = Math.round(parseFloat(m[1]) * factor * 1000) / 1000;
    return `${n}${m[2]}`;
  }
  // multiply every alpha in "rgb(r g b / 0.08)" by factor
  function scaleShadow(value, factor) {
    return value.replace(/\/\s*([\d.]+)\)/g, (_, a) => `/ ${Math.min(1, Math.round(parseFloat(a) * factor * 1000) / 1000)})`);
  }

  // ---- color: hex <-> OKLCH, and a 12-step scale like the design system's -------------

  const toLin = (c) => (c <= 0.04045 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4);
  function hexToOklch(hex) {
    const n = parseInt(hex.slice(1), 16);
    const [r, g, b] = [(n >> 16) & 255, (n >> 8) & 255, n & 255].map((v) => toLin(v / 255));
    const l = Math.cbrt(0.4122214708 * r + 0.5363325363 * g + 0.0514459929 * b);
    const m = Math.cbrt(0.2119034982 * r + 0.6806995451 * g + 0.1073969566 * b);
    const s = Math.cbrt(0.0883024619 * r + 0.2817188376 * g + 0.6299787005 * b);
    const L = 0.2104542553 * l + 0.793617785 * m - 0.0040720468 * s;
    const A = 1.9779984951 * l - 2.428592205 * m + 0.4505937099 * s;
    const B = 0.0259040371 * l + 0.7827717662 * m - 0.808675766 * s;
    return { L, C: Math.hypot(A, B), H: ((Math.atan2(B, A) * 180) / Math.PI + 360) % 360 };
  }
  function luminance(hex) {
    const n = parseInt(hex.slice(1), 16);
    const [r, g, b] = [(n >> 16) & 255, (n >> 8) & 255, n & 255].map((v) => toLin(v / 255));
    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
  }
  function contrast(hexA, hexB) {
    const [a, b] = [luminance(hexA), luminance(hexB)].sort((x, y) => y - x);
    return (a + 0.05) / (b + 0.05);
  }
  const textOn = (hex) => (contrast(hex, "#FFFFFF") >= contrast(hex, "#110E11") ? "#FFFFFF" : "#110E11");

  // Same lightness steps as the design system's generator; chroma peaks mid-scale
  const STEPS = {
    light: [0.985, 0.965, 0.93, 0.885, 0.83, 0.76, 0.66, 0.55, 0.42, 0.33, 0.25, 0.18],
    dark: [0.15, 0.18, 0.22, 0.26, 0.3, 0.35, 0.42, 0.52, 0.72, 0.8, 0.88, 0.96],
  };
  function scaleFor(hex, mode) {
    const { C, H } = hexToOklch(hex);
    const cMax = Math.max(0.04, Math.min(0.2, C * 1.6 + 0.02));
    return STEPS[mode].map((L) => {
      const f = Math.max(0, 1 - ((L - 0.5) / 0.5) ** 2);
      const chroma = 0.01 + (cMax - 0.01) * f;
      return `oklch(${L} ${chroma.toFixed(3)} ${H.toFixed(1)})`;
    });
  }

  // ---- build the override CSS ---------------------------------------------------------

  function changed() {
    return Object.keys(DEFAULTS).filter((k) => state[k] !== DEFAULTS[k]);
  }

  function blockFor(mode) {
    const o = original[mode];
    const lines = [];
    const set = (name, value) => lines.push(`  --${name}: ${value};`);

    if (state.radius !== 100) RADII.forEach((n) => set(n, scale(o[n], state.radius / 100)));
    if (state.pill) set("radius-medium", "9999px");
    if (state.density !== 100) [...SPACES, ...CONTROLS].forEach((n) => set(n, scale(o[n], state.density / 100)));
    if (state.shadow !== 100) SHADOWS.forEach((n) => set(n, scaleShadow(o[n], state.shadow / 100)));
    if (state.motion !== 100) DURATIONS.forEach((n) => set(n, state.motion === 0 ? "0ms" : scale(o[n], state.motion / 100)));
    if (state.font !== "geist") set("fontStack-sans", FONTS[state.font]);

    if (state.primary) {
      scaleFor(state.primary, mode).forEach((v, i) => set(`primary-${i + 1}`, v));
      if (mode === "light") {
        // The picked color is the button; hover moves toward the middle of the scale
        const { L } = hexToOklch(state.primary);
        set("primary-bgColor", state.primary);
        set("primary-bgColor-hover", `oklch(from ${state.primary} calc(l ${L < 0.45 ? "+ 0.07" : "- 0.06"}) c h)`);
        set("primary-fgColor", textOn(state.primary));
      } else {
        // Dark mode keeps the design system's mapping: a light step of the scale with dark
        // text. Set explicitly, because the light block's :root selector also matches here.
        set("primary-bgColor", "var(--primary-10)");
        set("primary-bgColor-hover", "var(--primary-11)");
        set("primary-fgColor", "var(--primary-1)");
      }
    }
    return lines.join("\n");
  }

  function buildCSS() {
    if (!changed().filter((k) => k !== "statusStyle").length) return "";
    const light = blockFor("light");
    const dark = blockFor("dark");
    let css = `/* Tweaks from the ds-playground panel */\n`;
    if (state.textSize !== 16) css += `html { font-size: ${(state.textSize / 16) * 100}%; }\n\n`;
    if (light) css += `:root, [data-color-mode="light"] {\n${light}\n}\n\n`;
    if (dark && dark !== light) {
      css += `[data-color-mode="dark"] {\n${dark}\n}\n\n`;
      css += `@media (prefers-color-scheme: dark) {\n  :root:not([data-color-mode]) {\n${dark.replace(/^/gm, "  ")}\n  }\n}\n`;
    }
    return css.trim() + "\n";
  }

  function apply() {
    let style = document.getElementById("tweaks-style");
    if (!style) {
      style = document.createElement("style");
      style.id = "tweaks-style";
      document.head.appendChild(style);
    }
    style.textContent = original ? buildCSS() : "";
    document.documentElement.setAttribute("data-status-style", state.statusStyle);
    // Remember the CSS so the layout can apply it before first paint on the next page
    try { localStorage.setItem(KEY + ":css", style.textContent); } catch (_) {}

    if (state.font === "inter" && !document.getElementById("tweaks-inter")) {
      document.head.appendChild(Object.assign(document.createElement("link"), {
        id: "tweaks-inter",
        rel: "stylesheet",
        href: "https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap",
      }));
    }
    updateReadouts();
  }

  // ---- export -------------------------------------------------------------------------

  function tokensJSON() {
    // Only the tokens that changed, grouped by the design-system repo file they belong in
    const pick = (mode) => {
      const out = {};
      for (const line of blockFor(mode).split("\n")) {
        const m = line.match(/--([\w-]+):\s*(.*);/);
        if (m) out[m[1]] = { $value: m[2] };
      }
      return out;
    };
    const isColor = (k) => /^(primary|shadow)/.test(k);
    const only = (obj, test) => Object.fromEntries(Object.entries(obj).filter(([k]) => test(k)));
    const light = pick("light");
    const dark = pick("dark");
    const files = {};
    const base = only(light, (k) => !isColor(k));
    if (Object.keys(base).length) files["tokens/base.json"] = base;
    if (Object.keys(only(light, isColor)).length) files["tokens/color.light.json"] = only(light, isColor);
    if (Object.keys(only(dark, isColor)).length) files["tokens/color.dark.json"] = only(dark, isColor);
    if (state.textSize !== 16) files.note = `Text size ${state.textSize}px: scale the text-* tokens, or set html { font-size: ${(state.textSize / 16) * 100}% } in base.css.`;
    return JSON.stringify(files, null, 2);
  }

  async function copy(text, what) {
    try {
      await navigator.clipboard.writeText(text);
      window.toast?.(`${what} copied`);
    } catch (_) {
      window.toast?.({ message: "Couldn’t copy. Your browser blocked clipboard access.", variant: "danger" });
    }
  }

  // ---- panel wiring -------------------------------------------------------------------

  function updateReadouts() {
    const panel = document.getElementById("tweaks");
    if (!panel) return;
    panel.querySelectorAll("[data-readout]").forEach((el) => {
      const k = el.dataset.readout;
      const v = state[k];
      el.textContent = k === "textSize" ? `${v}px` : k === "motion" && v === 0 ? "Off" : `${v}%`;
    });
    const hex = state.primary || "#1C0221";
    const ratio = contrast(hex, textOn(hex));
    const badge = panel.querySelector("[data-contrast]");
    if (badge) {
      const pass = ratio >= 4.5;
      badge.textContent = `${ratio.toFixed(1)}:1 · ${pass ? "passes AA" : "fails AA"}`;
      badge.className = `badge ${pass ? "badge--success" : "badge--danger"}`;
    }
    const count = panel.querySelector("[data-changed-count]");
    if (count) count.textContent = changed().length ? `${changed().length} changed` : "Defaults";
  }

  function syncControls() {
    const panel = document.getElementById("tweaks");
    if (!panel) return;
    for (const [k, v] of Object.entries(state)) {
      const el = panel.querySelector(`[name="tw-${k}"]`);
      if (!el) continue;
      if (el.type === "radio") {
        panel.querySelectorAll(`[name="tw-${k}"]`).forEach((r) => { r.checked = r.value === v; });
        continue;
      }
      if (el.type === "checkbox") el.checked = !!v;
      else if (k === "primary") el.value = (v || "#1C0221").toLowerCase();
      else el.value = v;
    }
    const hexField = panel.querySelector('[name="tw-primary-hex"]');
    if (hexField) hexField.value = (state.primary || "#1C0221").toUpperCase();
    panel.querySelectorAll("[data-swatch]").forEach((s) =>
      s.setAttribute("aria-pressed", String((state.primary || "#1C0221") === s.dataset.swatch)));
  }

  function setOpen(open) {
    const panel = document.getElementById("tweaks");
    const toggle = document.querySelector("[data-tweaks-toggle]");
    if (!panel) return;
    panel.hidden = !open;
    toggle?.setAttribute("aria-expanded", String(open));
    document.documentElement.toggleAttribute("data-tweaks-open", open);
    try { localStorage.setItem(KEY + ":open", open ? "1" : ""); } catch (_) {}
  }

  document.addEventListener("DOMContentLoaded", () => {
    original = readOriginal();
    syncControls();
    apply();

    const panel = document.getElementById("tweaks");
    if (!panel) return;

    let wasOpen = false;
    try { wasOpen = !!localStorage.getItem(KEY + ":open"); } catch (_) {}
    setOpen(wasOpen);

    document.addEventListener("click", (e) => {
      if (e.target.closest("[data-tweaks-toggle]")) {
        setOpen(panel.hidden);
        if (!panel.hidden) panel.querySelector("[data-tweaks-close]")?.focus();
      }
      if (e.target.closest("[data-tweaks-close]")) { setOpen(false); document.querySelector("[data-tweaks-toggle]")?.focus(); }
      if (e.target.closest("[data-tweaks-reset]")) {
        state = { ...DEFAULTS }; save(); syncControls(); apply();
        window.toast?.({ message: "Back to the design system’s defaults", variant: "info" });
      }
      if (e.target.closest("[data-tweaks-copy-css]")) copy(buildCSS() || "/* No changes */", "CSS");
      if (e.target.closest("[data-tweaks-copy-tokens]")) copy(tokensJSON(), "Tokens");
      const swatch = e.target.closest("[data-swatch]");
      if (swatch) {
        state.primary = swatch.dataset.swatch === "#1C0221" ? null : swatch.dataset.swatch;
        save(); syncControls(); apply();
      }
    });

    panel.addEventListener("keydown", (e) => {
      if (e.key === "Escape") { setOpen(false); document.querySelector("[data-tweaks-toggle]")?.focus(); }
    });

    panel.addEventListener("input", (e) => {
      const name = (e.target.name || "").replace(/^tw-/, "");
      if (name === "primary-hex") {
        const v = e.target.value.trim().replace("#", "");
        if (!/^[0-9a-f]{6}$/i.test(v)) return;
        state.primary = "#" + v.toUpperCase();
      } else if (!(name in DEFAULTS)) {
        return;
      } else if (e.target.type === "checkbox") {
        state[name] = e.target.checked;
      } else if (name === "primary") {
        state.primary = e.target.value.toUpperCase();
      } else if (name === "font" || name === "statusStyle") {
        state[name] = e.target.value;
      } else {
        state[name] = Number(e.target.value);
      }
      if (state.primary === "#1C0221") state.primary = null;
      save();
      syncControls();
      apply();
    });
  });
})();
