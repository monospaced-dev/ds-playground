<x-docs.layout :page="$page">
    <x-docs.example file="avatar.avatars" heading="Avatars" />

    <h2>Usage</h2>
    <p>A person (a circle) or a business, team or place (a rounded square, <code>square</code>): their photo, or their initials on a tint. The tint comes from the name, so a person keeps the same color everywhere. If the photo fails to load, the initials show instead.</p>
    <p><code>status</code> adds a dot in the corner: available, busy, away or offline.</p>

    <h2>Stacks</h2>
    <p>Overlapping avatars for who's involved, with "+N" for the rest.</p>
    <x-docs.example file="avatar.stack" heading="Stack" />

    <h2>Accessibility</h2>
    <ul>
        <li>The name is the avatar's accessible name. When the name is already written next to it, add <code>decorative</code> so screen readers don't hear it twice.</li>
        <li>The status dot is also in the accessible name ("Ana Reyes, available").</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="avatar" />
    <h3>Avatar stack</h3>
    <x-docs.props of="avatar-stack" />
</x-docs.layout>
