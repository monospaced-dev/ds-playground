<div style="width: 100%">
    <x-ui.tabs label="Schedule views" selected="week" :tabs="[
        'day' => ['label' => 'Day', 'href' => '#day', 'icon' => 'list'],
        'week' => ['label' => 'Week', 'href' => '#week', 'icon' => 'columns'],
        'month' => ['label' => 'Month', 'href' => '#month', 'icon' => 'calendar'],
    ]" />
</div>
