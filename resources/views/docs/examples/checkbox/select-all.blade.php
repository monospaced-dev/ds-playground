<div class="docs-stack">
    <x-ui.checkbox name="all_days" label="Every weekday" indeterminate />
    <div class="docs-stack" style="gap: var(--space-2); padding-inline-start: var(--space-5)">
        <x-ui.checkbox name="days[]" value="mon" label="Monday" checked />
        <x-ui.checkbox name="days[]" value="tue" label="Tuesday" checked />
        <x-ui.checkbox name="days[]" value="wed" label="Wednesday" />
    </div>
</div>
