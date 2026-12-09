<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\View\ViewException;
use Monospaced\DesignSystem\Calendar;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_the_calendar_page_loads_with_the_package_styles(): void
    {
        $html = $this->flatten($this->get('/calendar')->assertOk()->getContent());

        $this->assertStringContainsString('design-system/css/calendar.css', $html);
        $this->assertMatchesRegularExpression('/aria-current="page"\s*>Calendar<\/a>/', $html);
    }

    public function test_a_month_is_always_six_weeks_starting_on_the_week_start(): void
    {
        $html = Blade::render('<x-ui.calendar today="2026-12-12" />');

        $this->assertSame(42, substr_count($html, 'class="calendar__day'));
        $this->assertStringContainsString('December 2026', $html);
        // December 2026 starts on a Tuesday: the grid opens on Sunday Nov 29
        preg_match('/data-date="([\d-]+)"/', $html, $first);
        $this->assertSame('2026-11-29', $first[1]);
        $this->assertMatchesRegularExpression('/class="calendar__day is-outside"\s+data-date="2026-11-29"/', $html);

        $monday = Blade::render('<x-ui.calendar today="2026-12-12" week-start="1" />');
        $this->assertMatchesRegularExpression('/<th scope="col" abbr="Monday">Mo<\/th>/', $monday);
        $this->assertStringContainsString('data-date="2026-11-30"', $monday);
        $this->assertStringNotContainsString('data-date="2026-11-29"', $monday);
    }

    public function test_today_selection_disabled_days_and_marks_are_announced(): void
    {
        $html = $this->flatten(Blade::render(
            '<x-ui.calendar name="date" value="2026-12-16" today="2026-12-12" min="2026-12-12" :disabled-weekdays="[0]" :disabled="[\'2026-12-19\']" :marks="[\'2026-12-16\' => [\'tone\' => \'attention\', \'label\' => \'1 opening left\']]" />'
        ));

        $this->assertStringContainsString('data-date="2026-12-12" tabindex="-1" aria-label="Saturday, December 12, 2026" aria-pressed="false" aria-current="date"', $html);
        // The selected day holds the Tab stop
        $this->assertStringContainsString('class="calendar__day is-selected" data-date="2026-12-16" tabindex="0" aria-label="Wednesday, December 16, 2026, 1 opening left" aria-pressed="true"', $html);
        $this->assertStringContainsString('calendar__mark calendar__mark--attention', $html);
        $this->assertStringContainsString('aria-label="Saturday, December 19, 2026, unavailable" aria-pressed="false" aria-disabled="true"', $html);
        $this->assertStringContainsString('aria-label="Sunday, December 13, 2026, unavailable"', $html);
        $this->assertStringContainsString('aria-label="Friday, December 11, 2026, unavailable"', $html); // before min
        $this->assertStringContainsString('<input type="hidden" name="date" value="2026-12-16">', $html);
        // Can't go back past the min month
        $this->assertMatchesRegularExpression('/disabled[^>]*aria-label="Previous month"|aria-label="Previous month"[^>]*disabled/', $html);
    }

    public function test_range_and_multiple_post_the_right_field_names(): void
    {
        $range = $this->flatten(Blade::render('<x-ui.calendar name="stay" mode="range" :value="[\'start\' => \'2026-12-26\', \'end\' => \'2026-12-21\']" today="2026-12-12" />'));
        // A backwards range is put in order
        $this->assertStringContainsString('name="stay[start]" value="2026-12-21"', $range);
        $this->assertStringContainsString('name="stay[end]" value="2026-12-26"', $range);
        $this->assertSame(4, substr_count($range, '<td class="is-in-range">'));
        $this->assertStringContainsString('aria-multiselectable="true"', $range);

        $multi = $this->flatten(Blade::render('<x-ui.calendar name="off" mode="multiple" :value="[\'2026-12-14\', \'2026-12-28\']" today="2026-12-12" />'));
        $this->assertSame(2, substr_count($multi, 'name="off[]"'));
    }

    public function test_the_date_picker_shows_its_value_and_points_at_its_popover(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.form-control label="Date" name="date"><x-ui.date-picker value="2026-12-14" today="2026-12-12" /></x-ui.form-control>'));

        $this->assertMatchesRegularExpression('/<button type="button" class="text-input__field date-picker__field" id="([\w-]+)" popovertarget="\1-popover" aria-haspopup="dialog" aria-expanded="false"/', $html);
        $this->assertStringContainsString('<span class="date-picker__value">Mon, Dec 14, 2026</span>', $html);
        $this->assertStringContainsString('<label', $html);
        $this->assertStringContainsString('name="date" value="2026-12-14"', $html);

        $empty = Blade::render('<x-ui.date-picker name="d" mode="range" placeholder="Start – end" />');
        $this->assertStringContainsString('class="date-picker__value is-placeholder">Start – end</span>', $empty);
    }

    public function test_the_date_picker_can_pick_a_time_too(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.form-control label="When" name="when"><x-ui.date-picker time value="2026-12-14T09:30" min-time="09:00" max-time="11:00" :disabled-times="[\'10:00\']" /></x-ui.form-control>'));

        $this->assertStringContainsString('<span class="date-picker__value">Mon, Dec 14, 2026 · 9:30 AM</span>', $html);
        // One field posts the day and time together; the calendar inside posts nothing of its own
        $this->assertStringContainsString('<input type="hidden" name="when" value="2026-12-14T09:30" data-date-picker-value>', $html);
        $this->assertSame(1, substr_count($html, 'name="when"'));
        $this->assertStringContainsString('data-date="2026-12-14" data-picked="09:30"', $html);
        // Times every 30 minutes from 9 to 11, the picked one selected, a taken one disabled
        preg_match_all('/data-time="(\d\d:\d\d)"/', $html, $m);
        $this->assertSame(['09:00', '09:30', '10:00', '10:30', '11:00'], $m[1]);
        $this->assertMatchesRegularExpression('/data-time="09:30"\s+aria-selected="true"/', $html);
        $this->assertMatchesRegularExpression('/data-time="10:00"\s+aria-selected="false" tabindex="-1"\s+disabled aria-disabled="true"\s*>10:00 AM</', $html);
        $this->assertStringContainsString('role="listbox" aria-label="Time"', $html);

        // 24-hour times, a list of its own, nothing chosen yet
        $own = $this->flatten(Blade::render('<x-ui.date-picker name="t" time time-format="24" :times="[\'08:15\', \'13:45\']" />'));
        $this->assertStringContainsString('class="date-picker__value is-placeholder">Choose a date and time</span>', $own);
        $this->assertStringContainsString('>08:15</button>', $own);
        $this->assertStringContainsString('>13:45</button>', $own);
        $this->assertStringContainsString('name="t" value=""', $own);

        // Without time, nothing changes
        $plain = Blade::render('<x-ui.date-picker name="d" value="2026-12-14" />');
        $this->assertStringNotContainsString('date-picker__times', $plain);
        $this->assertStringContainsString('Choose a date', Blade::render('<x-ui.date-picker name="e" />'));
    }

    public function test_the_date_picker_can_take_a_start_and_end_time(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.form-control label="Block" name="block"><x-ui.date-picker time-range step="15" :value="[\'start\' => \'2026-12-15T10:30\', \'end\' => \'2026-12-15T12:30\']" /></x-ui.form-control>'));

        $this->assertStringContainsString('<span class="date-picker__value">Tue, Dec 15, 2026 · 10:30 AM – 12:30 PM</span>', $html);
        $this->assertStringContainsString('<input type="hidden" name="block[start]" value="2026-12-15T10:30" data-date-picker-start>', $html);
        $this->assertStringContainsString('<input type="hidden" name="block[end]" value="2026-12-15T12:30" data-date-picker-end>', $html);
        $this->assertSame(1, substr_count($html, 'name="block[start]"'));
        $this->assertStringNotContainsString('name="block" value', $html);   // the calendar inside posts nothing
        // Two labelled time fields under the calendar, a step of 15 minutes
        $this->assertMatchesRegularExpression('/<label class="form-control__label" for="block-start">Start time<\/label>.*?<input type="time" class="text-input__field date-picker__time-input" id="block-start" data-which="start"\s+value="10:30" step="900" min="07:00" max="21:00"/s', $html);
        $this->assertMatchesRegularExpression('/for="block-end">End time<\/label>.*?id="block-end" data-which="end"\s+value="12:30"/s', $html);
        $this->assertStringNotContainsString('date-picker__times', $html);

        $empty = $this->flatten(Blade::render('<x-ui.date-picker name="b" time-range start-label="From" end-label="To" />'));
        $this->assertStringContainsString('is-placeholder">Choose a date and times</span>', $empty);
        $this->assertStringContainsString('>From</label>', $empty);
        $this->assertStringContainsString('name="b[start]" value=""', $empty);
    }

    public function test_a_failed_submit_keeps_the_dates_and_shows_the_error(): void
    {
        $this->from('/calendar')->post('/calendar', ['date' => '2026-12-13', 'vacation' => ['start' => '2026-12-20', 'end' => '2026-12-18']])
            ->assertRedirect('/calendar')
            ->assertSessionHasErrors(['date', 'vacation.end']);

        $html = $this->flatten($this->withSession(['_old_input' => ['date' => '2026-12-13']])
            ->withViewErrors(['date' => 'We’re closed Sundays. Pick another day.'])
            ->get('/calendar')->getContent());
        $this->assertStringContainsString('<span class="date-picker__value">Sun, Dec 13, 2026</span>', $html);
        $this->assertStringContainsString('We’re closed Sundays. Pick another day.', $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
    }

    public function test_a_valid_date_saves(): void
    {
        $this->post('/calendar', ['date' => '2026-12-14'])
            ->assertRedirect('/calendar')
            ->assertSessionHas('toast', 'Saved for Mon, Dec 14');
    }

    public function test_schedule_events_land_on_the_right_rows_and_columns(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.schedule :columns="['ana' => 'Ana Reyes', 'leo' => ['label' => 'Leo Park', 'current' => true]]" from="08:00" to="18:00" now="10:40" slots :closed="['leo' => [['12:00', '13:00']]]">
                <x-ui.schedule-event column="leo" start="09:30" end="11:00" title="Maria Lopez" meta="Color" tone="primary" data-status="in_service" />
                <x-ui.schedule-event column="ana" start="10:15" end="10:45" title="James Carter" href="/appointments/2" lane="1" lanes="2" />
            </x-ui.schedule>
        BLADE));

        $this->assertStringContainsString('--schedule-columns: 2; --schedule-rows: 120;', $html);
        // 09:30 is 90 minutes in: row 19, and 90 minutes long: 18 rows of 5 minutes
        $this->assertStringContainsString('style="grid-column: 3; grid-row: 19 / span 18; --lane: 0; --lanes: 1"', $html);
        $this->assertStringContainsString('class="schedule-event schedule-event--primary" data-status="in_service"', $html);
        $this->assertStringContainsString('9:30 – 11:00 AM', $html);
        $this->assertStringContainsString('<span class="sr-only">, Leo Park</span>', $html);
        // Short events are one line; links stay links
        $this->assertMatchesRegularExpression('/<a [^>]*class="schedule-event schedule-event--neutral schedule-event--short"[^>]*href="\/appointments\/2"/', $html);
        $this->assertStringContainsString('aria-label="Now, 10:40 AM"', $html);
        // Lunch is blocked: no slot to book Leo at noon, but Ana is open
        $this->assertStringNotContainsString('aria-label="Book Leo Park at 12:00 PM"', $html);
        $this->assertStringContainsString('aria-label="Book Ana Reyes at 12:00 PM"', $html);
        $this->assertStringContainsString('schedule__column-head is-current', $html);
    }

    public function test_an_event_in_an_unknown_column_fails_loudly(): void
    {
        $this->expectException(ViewException::class);
        $this->expectExceptionMessage('unknown column [sam]');

        Blade::render('<x-ui.schedule :columns="[\'ana\' => \'Ana\']"><x-ui.schedule-event column="sam" start="09:00" end="10:00" title="X" /></x-ui.schedule>');
    }

    public function test_times_read_naturally(): void
    {
        $this->assertSame('9:30 – 11:00 AM', Calendar::span(570, 660));
        $this->assertSame('11:30 AM – 12:15 PM', Calendar::span(690, 735));
        $this->assertSame('12 PM', Calendar::clock(720, true));
        $this->assertSame('Dec 21 – Dec 26, 2026', Calendar::display('range', Calendar::selection('range', ['2026-12-21', '2026-12-26'])));
        $this->assertSame('3 dates', Calendar::display('multiple', Calendar::selection('multiple', ['2026-12-01', '2026-12-02', '2026-12-03'])));
    }
}
