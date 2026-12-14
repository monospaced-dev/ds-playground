<div class="docs-stack">
    <x-ui.choice-group label="Visit type" name="visit_type" selected="salon">
        <x-ui.radio value="salon" label="In the salon" />
        <x-ui.radio value="video" label="Video consultation" hint="15 minutes, free." />
        <x-ui.radio value="home" label="Home visit" hint="Not available in your area." disabled />
    </x-ui.choice-group>
</div>
