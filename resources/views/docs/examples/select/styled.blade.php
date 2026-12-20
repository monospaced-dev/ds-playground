<div class="docs-stack">
    <x-ui.form-control label="Service" name="service_styled" required>
        <x-ui.select picker="styled" placeholder="Choose a service" :options="[
            'cut' => 'Haircut',
            'color' => 'Color',
            'blowout' => 'Blowout',
            'treatment' => 'Treatment',
        ]" />
    </x-ui.form-control>

    <x-ui.form-control label="Stylist" name="stylist_styled">
        <x-ui.select picker="styled">
            <option value="any">First available</option>
            <optgroup label="Downtown">
                <option value="ana">Ana Reyes</option>
                <option value="leo" disabled>Leo Park (away)</option>
            </optgroup>
            <optgroup label="Northside">
                <option value="maya">Maya Chen</option>
            </optgroup>
        </x-ui.select>
    </x-ui.form-control>
</div>
