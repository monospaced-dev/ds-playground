<div class="docs-stack">
    <x-ui.choice-group label="Add-ons" name="addons" hint="Pick any." optional :selected="['conditioning']">
        <x-ui.checkbox value="conditioning" label="Deep conditioning" aside="+$25" />
        <x-ui.checkbox value="gloss" label="Gloss" aside="+$30" />
        <x-ui.checkbox value="bang" label="Bang trim" aside="+$10" />
    </x-ui.choice-group>
</div>
