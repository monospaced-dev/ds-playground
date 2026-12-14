<div class="docs-stack" style="max-width: 420px">
    <x-ui.form-control label="Inspiration photo" name="photo_id" hint="Sent as soon as you pick it.">
        <x-ui.file-upload accept="image/*" types="An image" :max-size="2" upload="/uploads" />
    </x-ui.form-control>
</div>
