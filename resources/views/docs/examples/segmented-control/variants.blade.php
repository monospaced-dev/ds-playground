<div class="docs-stack" style="max-width: 360px">
    <x-ui.segmented-control label="Density" name="density" value="comfortable" size="small"
        :options="['compact' => 'Compact', 'comfortable' => 'Comfortable']" />
    <x-ui.segmented-control label="Show" name="show" value="day" block
        :options="['day' => 'Day', 'week' => 'Week', 'month' => 'Month']" />
</div>
