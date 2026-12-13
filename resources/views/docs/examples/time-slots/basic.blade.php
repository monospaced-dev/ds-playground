<div style="width: 100%; max-width: 460px">
    <x-ui.time-slots label="Time" name="slot_time" :duration="45"
        from="09:00" to="17:00" every="30"
        :booked="['10:00', '10:30', '13:00']"
        :limited="['11:30' => 1, '15:00' => 2]" />
</div>
