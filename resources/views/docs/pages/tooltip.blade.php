<x-docs.layout :page="$page">
    <x-docs.example file="tooltip.basic" heading="Tooltips" />

    <h2>Usage</h2>
    <p>A short label shown on hover and keyboard focus. Add <code>data-tooltip="…"</code> to anything focusable. Icon buttons get one from their <code>aria-label</code> automatically: <code>tooltip="…"</code> changes it and <code>:tooltip="false"</code> turns it off.</p>
    <ul>
        <li><code>data-tooltip-shortcut="⌘K"</code> adds a key to the label.</li>
        <li><code>data-tooltip-placement="bottom"</code> shows it below instead of above.</li>
    </ul>
    <p>Keep it to a few words. Anything longer, or anything people must read, belongs on the page.</p>

    <h2>Behavior</h2>
    <ul>
        <li>Hover waits 450ms, so passing over a toolbar doesn't flash labels. Once one has shown, the next shows at once, so reading along a toolbar is quick. Keyboard focus shows it right away.</li>
        <li>It hides on pointer down, Escape, scroll and blur. Disabled elements don't show one.</li>
        <li>There's one shared tooltip in the top layer, so it sits above dialogs and drawers.</li>
    </ul>

    <h2>Accessibility</h2>
    <ul>
        <li>When the tooltip repeats the element's name (most icon buttons), it's hidden from screen readers; when it adds something, it's linked with <code>aria-describedby</code>.</li>
        <li>Touch has no hover, so never put anything essential only in a tooltip: an icon button's <code>aria-label</code> is its real name, and the tooltip just shows it.</li>
    </ul>
</x-docs.layout>
