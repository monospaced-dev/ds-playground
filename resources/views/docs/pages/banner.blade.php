<x-docs.layout :page="$page">
    <x-docs.example file="banner.variants" heading="Variants" />

    <h2>Usage</h2>
    <p>A message that belongs to the page: something people should know while they're here, like a deposit that's due, a sync that failed, or a feature that changed. It stays until the situation changes or it's dismissed. For a quick "done" after an action, use a <a href="{{ route('docs', 'toast') }}">toast</a>.</p>
    <ul>
        <li><strong>Info</strong> (the default) for news and context.</li>
        <li><strong>Success</strong> for a result that matters on this page.</li>
        <li><strong>Attention</strong> for something that needs doing soon.</li>
        <li><strong>Danger</strong> for something broken or blocked.</li>
    </ul>
    <p>Put one action in the <code>actions</code> slot when there's an obvious next step. <code>full</code> makes it a full-width strip, for the top of a page or card.</p>

    <h2>Dismissible</h2>
    <p><code>dismissible</code> adds a close button. With <code>dismiss-key</code>, the browser remembers it was closed and it stays gone.</p>
    <x-docs.example file="banner.dismissible" heading="Dismissible" />

    <h2>Accessibility</h2>
    <ul>
        <li>Each variant has its own icon, so the meaning isn't carried by color alone.</li>
        <li>Info and success banners are status messages (<code>role="status"</code>); attention and danger banners are alerts (<code>role="alert"</code>), announced right away when they appear after something happens.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="banner" />
</x-docs.layout>
