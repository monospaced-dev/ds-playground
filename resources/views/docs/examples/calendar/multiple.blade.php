<x-ui.calendar name="days_off" mode="multiple" :value="[
    today()->addDays(1)->toDateString(),
    today()->addDays(8)->toDateString(),
]" label="Days off" :week-start="1" />
