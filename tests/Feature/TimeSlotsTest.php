<?php

namespace Tests\Feature;

use App\Support\DemoSlots;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class TimeSlotsTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_slots_are_grouped_radios_with_booked_and_nearly_full_times(): void
    {
        $html = $this->flatten(Blade::render(
            '<x-ui.time-slots label="Time" name="time" value="11:30" :duration="45" from="09:00" to="18:00" every="30" :booked="[\'09:00\', \'13:00\']" :limited="[\'11:00\' => 1]" />'
        ));

        $this->assertStringContainsString('<fieldset class="time-slots choice-group" id="time" data-time-slots data-duration="45"', $html);
        $this->assertStringContainsString('<legend class="choice-group__legend"> <span>Time</span>', $html);
        $this->assertSame(18, substr_count($html, 'class="time-slot__input"'));
        foreach (['Morning <span class="time-slots__count">5 open</span>', 'Afternoon <span class="time-slots__count">9 open</span>', 'Evening <span class="time-slots__count">2 open</span>'] as $group) {
            $this->assertStringContainsString($group, $html);
        }
        $this->assertMatchesRegularExpression('/value="11:30"\s+checked/', $html);
        $this->assertMatchesRegularExpression('/<label class="time-slot is-booked">\s*<input[^>]*value="09:00"\s+disabled>\s*<span class="time-slot__time">9:00 AM<\/span>\s*<span class="sr-only">, booked<\/span>/', $html);
        $this->assertMatchesRegularExpression('/<label class="time-slot is-limited">.*?value="11:00".*?<span class="time-slot__note">1 left<\/span>/', $html);
        // The chosen slot's range, with the end worked out from the duration
        $this->assertStringContainsString('data-time-slots-summary aria-live="polite" >', $html);
        $this->assertStringContainsString('11:30 AM – 12:15 PM', $html);
    }

    public function test_booked_times_can_be_left_out_and_groups_turned_off(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.time-slots label="Time" name="t" :group="false" hide-booked :slots="[\'12:00\', \'12:45\', [\'time\' => \'14:30\', \'left\' => 2]]" :booked="[\'12:45\']" />'));

        $this->assertSame(2, substr_count($html, 'class="time-slot__input"'));
        $this->assertStringNotContainsString('12:45', $html);
        $this->assertStringNotContainsString('time-slots__group-label', $html);
        $this->assertStringContainsString('2 left', $html);
        $this->assertMatchesRegularExpression('/data-time-slots-summary aria-live="polite"\s+hidden/', $html);
    }

    public function test_nothing_open_shows_an_empty_state_or_your_own(): void
    {
        $default = $this->flatten(Blade::render('<x-ui.time-slots label="Time" name="t" :slots="[\'09:00\']" :booked="[\'09:00\']" />'));
        $this->assertStringContainsString('<p class="empty-state__title">No open times this day</p>', $default);
        $this->assertStringNotContainsString('time-slot__input', $default);

        $custom = $this->flatten(Blade::render('<x-ui.time-slots label="Time" :slots="[]"><x-slot:none><p>Join the waitlist</p></x-slot:none></x-ui.time-slots>'));
        $this->assertStringContainsString('<p>Join the waitlist</p>', $custom);
        $this->assertStringNotContainsString('empty-state', $custom);
    }

    public function test_errors_and_old_input(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.time-slots label="Time" name="time" error="Pick a time to book." :slots="[\'09:30\', \'10:15\']" />'));
        $this->assertStringContainsString('class="time-slots choice-group choice-group--invalid"', $html);
        $this->assertStringContainsString('aria-describedby="time-error"', $html);
        $this->assertStringContainsString('Pick a time to book.', $html);

        // After a failed submit, the time that was picked comes back chosen
        $s = DemoSlots::for(DemoSlots::TODAY);
        $picked = array_values(array_diff($s['times'], $s['booked']))[1];
        $page = $this->flatten($this->withSession(['_old_input' => ['booking_time' => $picked]])->get('/calendar')->getContent());
        $this->assertMatchesRegularExpression('/name="booking_time" value="'.$picked.'"\s+checked/', $page);
    }

    public function test_the_calendar_dots_and_the_loaded_times_agree(): void
    {
        $marks = DemoSlots::marks();
        $this->assertSame('1 opening left', $marks['2026-12-16']['label']);

        foreach (['2026-12-16' => 1, '2026-12-21' => 7, '2026-12-18' => 2] as $date => $open) {
            $html = $this->flatten($this->get("/calendar/slots?date={$date}")->assertOk()->getContent());
            $this->assertSame($open, preg_match_all('/class="time-slot__input"[^>]*value="[\d:]+"\s*>/', $html), $date);
        }

        $this->assertStringContainsString('Fully booked', $this->get('/calendar/slots?date=2026-12-19')->getContent());
        $this->assertStringContainsString('No open times this day', $this->get('/calendar/slots?date=2026-12-13')->getContent()); // a Sunday
        $this->get('/calendar/slots?date=nope')->assertNotFound();
    }

    public function test_the_pages_use_it(): void
    {
        $calendar = $this->flatten($this->get('/calendar')->getContent());
        $this->assertStringContainsString('<div data-booking-slots> <fieldset class="time-slots choice-group"', $calendar);
        $this->assertStringContainsString('id="slots-title">Time slots</h2>', $calendar);

        $preview = $this->flatten($this->get('/preview')->getContent());
        $this->assertStringContainsString('<fieldset class="time-slots choice-group" id="pv_time" data-time-slots data-duration="45"', $preview);
    }
}
