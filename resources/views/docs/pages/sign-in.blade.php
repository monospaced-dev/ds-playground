<x-docs.layout :page="$page">
    <x-docs.example file="blocks.sign-in" heading="Sign in" :padded="false" />

    <h2>What it uses</h2>
    <ul>
        <li><a href="{{ route('docs', 'card') }}">Card</a> with large padding, and <a href="{{ route('docs', 'form-control') }}">form controls</a> around large <a href="{{ route('docs', 'text-input') }}">text inputs</a>: large is easier to tap on a phone.</li>
        <li><code>autocomplete="username"</code> and <code>"current-password"</code>, so password managers fill it in.</li>
        <li>A <a href="{{ route('docs', 'checkbox') }}">checkbox</a> for "keep me signed in", and a full-width primary <a href="{{ route('docs', 'button') }}">button</a>.</li>
    </ul>
    <p>The layout classes (<code>block-…</code>) are this site's, to show the arrangement; use your own.</p>

    <h2>Errors</h2>
    <p>On a failed sign-in, return to the form with an error on the email field ("Those details don't match an account"), not on both fields, and keep the email filled in. Don't say which of the two was wrong.</p>
</x-docs.layout>
