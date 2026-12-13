<x-docs.layout :page="$page">
    <x-docs.example file="menu.actions" heading="Actions" height="220px" />

    <h2>Usage</h2>
    <p>A list of actions that pops up from a button: the "⋯" menu on a row, "Sort by". Point the button's <code>popovertarget</code> at the menu's <code>id</code>. It's built on the browser's Popover API, so it sits above everything and closes on Escape or a click outside; <code>ds.js</code> places it next to its button and flips it above when there's no room below.</p>
    <ul>
        <li>An item with <code>href</code> is a link; otherwise a button. Anything else you add goes on it: <code>wire:click</code>, <code>form</code> and <code>type="submit"</code>, or <code>command</code> and <code>commandfor</code> to open a dialog.</li>
        <li><code>hint</code> shows a shortcut at the end; <code>danger</code> is for destructive actions; <code>disabled</code> items stay findable by screen readers but do nothing.</li>
        <li><code>x-ui.menu-heading</code> labels a group and <code>x-ui.menu-divider</code> separates groups.</li>
    </ul>

    <h2>Choices</h2>
    <p>Give items <code>:checked="true"</code> or <code>:checked="false"</code> and they become a set of choices, with a check mark on the chosen one: sort orders, Light / Dark / System.</p>
    <x-docs.example file="menu.choices" heading="Choices" height="220px" />

    <h2>Menu or select?</h2>
    <p>A menu does things. To choose a value in a form, use a <a href="{{ route('docs', 'select') }}">select</a>, <a href="{{ route('docs', 'combobox') }}">combobox</a> or <a href="{{ route('docs', 'radio') }}">radios</a>.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>The button gets <code>aria-haspopup</code> and <code>aria-expanded</code>; opening the menu moves focus to its first item.</li>
        <li>Up and Down move through items, Home and End jump to the ends, typing a letter jumps to an item, and Escape closes it and returns focus to the button.</li>
        <li>Checked items use <code>role="menuitemradio"</code>, so screen readers say which one is chosen.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="menu" />
    <h3>Menu item</h3>
    <x-docs.props of="menu-item" />
</x-docs.layout>
