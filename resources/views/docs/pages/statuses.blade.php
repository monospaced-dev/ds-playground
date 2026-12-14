<x-docs.layout :page="$page">
    <p>A status is one of your app's states, named once in config: always the same word, the same color and the same dot shape, on every screen. Pages use the key, so "Deposit due" can't turn into "Awaiting deposit" somewhere else.</p>

    <x-docs.example file="statuses.all" heading="This app's statuses" align="start" />

    <h2>Define them</h2>
    <p>In <code>config/design-system.php</code> (publish it with <code>php artisan vendor:publish --tag=design-system-config</code>):</p>
    <x-docs.code lang="php" label="config/design-system.php">
        'statuses' => [
            'pending'     => ['label' => 'Pending', 'tone' => 'neutral', 'shape' => 'ring'],
            'confirmed'   => ['label' => 'Confirmed', 'tone' => 'info'],
            'deposit_due' => ['label' => 'Deposit due', 'tone' => 'attention'],
            'completed'   => ['label' => 'Completed', 'tone' => 'neutral', 'shape' => 'square', 'ended' => true],
            'cancelled'   => ['label' => 'Cancelled', 'tone' => 'neutral', 'shape' => 'dash', 'ended' => true],
        ],
    </x-docs.code>
    <ul>
        <li><strong>tone</strong>: neutral, primary, success, attention, danger or info.</li>
        <li><strong>shape</strong>: dot (the default), ring, square or dash. A second signal, so two gray statuses still look different, and color is never the only cue.</li>
        <li><strong>ended</strong>: the thing is over. Rows and cards with an ended status recede.</li>
        <li>Anything else you add (a description for a legend) is yours: <code>Status::all()</code> returns it.</li>
    </ul>

    <h2>Show one</h2>
    <x-docs.code>
        @verbatim
        <x-ui.status is="confirmed" />
        <x-ui.status :is="$booking->status" size="large" />
        @endverbatim
    </x-docs.code>
    <p>An unknown key throws an error listing the keys there are, so a typo shows up in development rather than as a gray badge.</p>

    <h2>Three styles</h2>
    <p>Pick one for the whole app with <code>status_style</code> in the config, and put it on the page: <code>&lt;html data-status-style="@{{ \Monospaced\DesignSystem\Status::style() }}"&gt;</code>. Any element can override it for what's inside.</p>
    <x-docs.example file="statuses.styles" heading="Badge, dot and edge" align="start" />

    <h2>Rows and cards</h2>
    <p>Tie a table row or a card to a status, so the edge style can color it and ended items recede:</p>
    <x-docs.code>
        @verbatim
        <tr {{ \Monospaced\DesignSystem\Status::attributes($booking->status) }}>
        <x-ui.card :status="$booking->status">...</x-ui.card>
        @endverbatim
    </x-docs.code>

    <h2>From PHP</h2>
    <p><code>Status::label()</code>, <code>::tone()</code>, <code>::find()</code> and <code>::all()</code> read the configuration, for JSON responses or validation: <code>Rule::in(array_keys(Status::all()))</code>.</p>

    <h2>Props</h2>
    <x-docs.props of="status" />
</x-docs.layout>
