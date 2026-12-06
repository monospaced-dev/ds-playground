<?php

return [

    /*
    | The salon's booking statuses. Order follows a booking's life: requested, confirmed,
    | arrived, in service, done. The two that end it early come last. "description" is ours:
    | the Preview page's legend reads it back.
    */
    'statuses' => [
        'pending' => ['label' => 'Pending', 'tone' => 'neutral', 'shape' => 'ring', 'description' => 'Requested, not confirmed yet'],
        'confirmed' => ['label' => 'Confirmed', 'tone' => 'info', 'description' => 'Booked and confirmed'],
        'deposit_due' => ['label' => 'Deposit due', 'tone' => 'attention', 'description' => 'Released if unpaid 24 hours before'],
        'checked_in' => ['label' => 'Checked in', 'tone' => 'success', 'description' => 'Arrived and waiting'],
        'in_service' => ['label' => 'In the chair', 'tone' => 'primary', 'description' => 'Service has started'],
        'completed' => ['label' => 'Completed', 'tone' => 'neutral', 'shape' => 'square', 'ended' => true, 'description' => 'Finished and paid'],
        'no_show' => ['label' => 'No-show', 'tone' => 'danger', 'description' => 'Didn’t arrive, fee may apply'],
        'cancelled' => ['label' => 'Cancelled', 'tone' => 'neutral', 'shape' => 'dash', 'ended' => true, 'description' => 'Called off, slot released'],
    ],

    // badge | dot | edge. The Tweaks panel overrides it in the browser.
    'status_style' => 'badge',

];
