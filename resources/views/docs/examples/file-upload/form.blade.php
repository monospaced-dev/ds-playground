<div class="docs-stack" style="max-width: 420px">
    <x-ui.form-control label="Documents" name="documents" hint="Insurance card, intake form.">
        <x-ui.file-upload multiple accept=".pdf,image/jpeg,image/png" types="PDF, JPG or PNG" :max-size="5" :max-files="3" />
    </x-ui.form-control>
</div>
