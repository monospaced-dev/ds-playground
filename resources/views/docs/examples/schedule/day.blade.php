<div style="width: 100%">
    <x-ui.schedule from="09:00" to="15:00" now="10:40" slots label="Saturday schedule" style="--schedule-max-height: 420px" :columns="[
        'ana' => ['label' => 'Ana Reyes', 'meta' => '3 booked', 'avatar' => 'Ana Reyes'],
        'leo' => ['label' => 'Leo Park', 'meta' => '2 booked', 'avatar' => 'Leo Park'],
        'sam' => ['label' => 'Sam Diaz', 'meta' => 'Off at 1', 'avatar' => 'Sam Diaz'],
    ]" :closed="['sam' => [['13:00', '15:00']], 'leo' => [['12:00', '12:30']]]">
        <x-ui.schedule-event column="ana" start="09:30" end="12:30" tone="primary" title="Maria Lopez" meta="Balayage" />
        <x-ui.schedule-event column="ana" start="13:00" end="13:45" title="Rosa Diaz" meta="Haircut" />
        <x-ui.schedule-event column="leo" start="09:00" end="09:45" tone="success" title="Sam Kim" meta="Fade" muted />
        <x-ui.schedule-event column="leo" start="10:30" end="11:15" tone="info" title="Jo Patel" meta="Kids cut" />
        <x-ui.schedule-event column="sam" start="10:00" end="11:00" tone="attention" title="Ava Chen" meta="Deposit due" />
    </x-ui.schedule>
</div>
