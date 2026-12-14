<x-docs.layout :page="$page">
    <x-docs.example file="button.variants" heading="Variants" />

    <h2>Usage</h2>
    <div class="docs-dos">
        <div class="docs-do">
            <p class="docs-do__title">Do</p>
            <ul>
                <li>Use one primary button per view, for the thing most people came to do.</li>
                <li>Name the action with a verb: "Book appointment", "Save changes".</li>
                <li>Use a link (<code>href</code>) when the button goes somewhere.</li>
            </ul>
        </div>
        <div class="docs-do docs-do--dont">
            <p class="docs-do__title">Don't</p>
            <ul>
                <li>Put two primary buttons side by side; make one of them secondary.</li>
                <li>Use danger for anything that isn't destructive.</li>
                <li>Disable a submit button to hint that a form is incomplete; let it submit and show what's missing.</li>
            </ul>
        </div>
    </div>

    <h2>Variants</h2>
    <p><strong>Primary</strong> is the main action. <strong>Secondary</strong> (the default) is everything else. <strong>Ghost</strong> is for quiet actions in toolbars and footers. <strong>Danger</strong> is for actions that delete or cancel something.</p>

    <h2>Sizes</h2>
    <p>Medium (32px) fits most places. Small (28px) is for toolbars and dense tables; large (40px) for the main action on a phone or a sign-in page.</p>
    <x-docs.example file="button.sizes" heading="Sizes" />

    <h2>With icons</h2>
    <p>Put an icon in the <code>leading</code> or <code>trailing</code> slot; it's sized for you. A button with only an icon is <code>x-ui.icon-button</code>, and it needs an <code>aria-label</code>, which also shows as its tooltip.</p>
    <x-docs.example file="button.icons" heading="With icons" />

    <h2>Loading, disabled and links</h2>
    <p><code>loading</code> shows a spinner, keeps the button's width and blocks a second submit. A form's submit button gets it on its own when the form is sent. With <code>href</code> the button renders as a link.</p>
    <x-docs.example file="button.states" heading="States" />

    <h2>Full width</h2>
    <x-docs.example file="button.block" heading="Full width" />

    <h2>In a form</h2>
    <p>Buttons default to <code>type="button"</code>, so a button in a form never submits it by surprise. Set <code>type="submit"</code> on the one that should.</p>
    <x-docs.example file="button.form" heading="In a form" />

    <h2>Accessibility</h2>
    <ul>
        <li>It's a real <code>&lt;button&gt;</code> (or <code>&lt;a&gt;</code> with <code>href</code>): Enter and Space work, and screen readers announce it as a button or link.</li>
        <li>Loading sets <code>aria-busy</code> and keeps the label in place, so screen readers still hear what the button does.</li>
        <li>Disabled buttons can't be focused. If people need to know why something isn't available, say so in text next to it.</li>
        <li>Icon buttons take their name from <code>aria-label</code>.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="button" />

    <h3>Icon button</h3>
    <x-docs.props of="icon-button" />
</x-docs.layout>
