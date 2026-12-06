@php
    use App\Support\BookingStatus;

    // The playground's "today", so the page looks the same whenever you open it
    $today = '2026-12-12';

    // Availability for the booking calendar: a dot per day, read out to screen readers
    $availability = [
        '2026-12-14' => ['tone' => 'success', 'label' => '6 openings'],
        '2026-12-15' => ['tone' => 'success', 'label' => '5 openings'],
        '2026-12-16' => ['tone' => 'attention', 'label' => '1 opening left'],
        '2026-12-17' => ['tone' => 'success', 'label' => '4 openings'],
        '2026-12-18' => ['tone' => 'attention', 'label' => '2 openings left'],
        '2026-12-21' => ['tone' => 'success', 'label' => '7 openings'],
        '2026-12-22' => ['tone' => 'success', 'label' => '6 openings'],
        '2026-12-23' => ['tone' => 'attention', 'label' => '1 opening left'],
    ];
    $fullyBooked = ['2026-12-19', '2026-12-24', '2026-12-25'];

    $stylists = [
        'ana' => ['label' => 'Ana Reyes', 'meta' => '5 booked', 'avatar' => 'Ana Reyes'],
        'leo' => ['label' => 'Leo Park', 'meta' => '2 booked', 'avatar' => 'Leo Park'],
        'sam' => ['label' => 'Sam Diaz', 'meta' => '2 booked', 'avatar' => 'Sam Diaz'],
    ];
    // [column, start, end, client, service, status key, lane, lanes]
    $day = [
        ['leo', '08:30', '09:00', 'Grace Liu', 'Trim', 'completed'],
        ['sam', '09:00', '09:30', 'Omar Haddad', 'Beard trim', 'no_show'],
        ['ana', '09:30', '11:30', 'Maria Lopez', 'Color', 'in_service', 0, 2],
        ['leo', '10:15', '10:45', 'James Carter', 'Haircut', 'checked_in'],
        ['ana', '11:00', '11:45', 'Priya Shah', 'Blowout', 'deposit_due', 1, 2],
        ['sam', '13:30', '14:00', 'Daniel Kim', 'Haircut', 'confirmed'],
        ['ana', '14:15', '14:45', 'Hannah Wells', 'Consultation', 'cancelled'],
        ['ana', '15:00', '17:00', 'Sofia Rossi', 'Color and cut', 'pending'],
    ];
    $tone = fn (string $status) => BookingStatus::ALL[$status]['variant'];
    $lunch = [['12:00', '13:00']];

    $week = [];
    foreach (range(7, 13) as $d) {
        $date = \Carbon\CarbonImmutable::parse("2026-12-{$d}");
        $week[$date->format('Y-m-d')] = ['label' => $date->format('D j'), 'current' => $date->format('Y-m-d') === $today];
    }
    // [day, start, end, client, service, status]
    $weekEvents = [
        ['2026-12-07', '10:00', '11:00', 'Elena Petrova', 'Highlights', 'completed'],
        ['2026-12-08', '09:30', '10:00', 'Marcus Johnson', 'Beard trim', 'completed'],
        ['2026-12-08', '15:30', '16:15', 'Noah Williams', 'Haircut', 'cancelled'],
        ['2026-12-09', '12:00', '14:30', 'Aisha Bello', 'Color and cut', 'completed'],
        ['2026-12-10', '14:30', '16:00', 'Maria Lopez', 'Color', 'completed'],
        ['2026-12-11', '10:15', '11:00', 'Priya Shah', 'Blowout', 'completed'],
        ['2026-12-11', '13:00', '15:00', 'Sofia Rossi', 'Color and cut', 'completed'],
        ['2026-12-12', '09:30', '11:30', 'Maria Lopez', 'Color', 'in_service'],
        ['2026-12-12', '11:00', '11:45', 'Priya Shah', 'Blowout', 'deposit_due'],
        ['2026-12-12', '15:00', '17:00', 'Sofia Rossi', 'Color and cut', 'pending'],
    ];
@endphp

<x-layout title="Calendar">
    <h1 class="page-title">Calendar, date picker and schedule</h1>
    <p class="page-lead">Three views of time. Calendar picks dates, the date picker puts one in a form field, and the schedule lays out a day or week by the hour.</p>

    <div class="stack">
        <section class="card card-pad" aria-labelledby="book-title">
            <h2 class="section-title" id="book-title">Booking: pick a day, then a time</h2>
            <div class="cal-booking">
                <x-ui.calendar name="booking_date" :today="$today" :min="$today" max="2027-02-28"
                    :disabled-weekdays="[0]" :disabled="$fullyBooked" :marks="$availability"
                    label="Choose an appointment date" data-booking-calendar />
                <div class="cal-booking__times">
                    <p class="cal-booking__day" data-booking-day>Choose a day to see open times.</p>
                    <div class="cal-booking__slots" role="group" aria-label="Open times" data-booking-slots hidden>
                        @foreach (['9:00 AM', '9:30 AM', '10:45 AM', '1:00 PM', '2:30 PM', '4:15 PM'] as $time)
                            <x-ui.button size="small" class="cal-slot" aria-pressed="false" data-slot>{{ $time }}</x-ui.button>
                        @endforeach
                    </div>
                    <div class="cal-legend" aria-hidden="true">
                        <span class="calendar__mark calendar__mark--success cal-legend__dot"></span><span>Open</span>
                        <span class="calendar__mark calendar__mark--attention cal-legend__dot"></span><span>Almost full</span>
                        <span class="cal-legend__struck">19</span><span>Fully booked or closed</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="cal-pair">
            <section class="card card-pad" aria-labelledby="range-title">
                <h2 class="section-title" id="range-title">Range: time off</h2>
                <x-ui.calendar name="time_off" mode="range" :today="$today" :value="['start' => '2026-12-21', 'end' => '2026-12-26']" data-range-calendar />
                <p class="muted cal-output" data-range-output>Dec 21 – Dec 26, 2026 · 6 days</p>
            </section>

            <section class="card card-pad" aria-labelledby="multi-title">
                <h2 class="section-title" id="multi-title">Several dates: Leo’s days off</h2>
                <x-ui.calendar name="days_off" mode="multiple" :today="$today" week-start="1"
                    :value="['2026-12-14', '2026-12-15', '2026-12-28']" data-multi-calendar />
                <p class="muted cal-output" data-multi-output>3 days chosen. Weeks start on Monday here.</p>
            </section>
        </div>

        <section class="card card-pad" aria-labelledby="picker-title">
            <h2 class="section-title" id="picker-title">Date picker in a form</h2>
            <form method="POST" action="{{ route('calendar.store') }}" class="cal-form" novalidate>
                @csrf
                <x-ui.form-control label="Appointment date" name="date" hint="Closed Sundays.">
                    <x-ui.date-picker :today="$today" :min="$today" :disabled-weekdays="[0]" :disabled-dates="$fullyBooked" :marks="$availability" />
                </x-ui.form-control>
                <x-ui.form-control label="Vacation" name="vacation" optional>
                    <x-ui.date-picker mode="range" :today="$today" placeholder="Start – end" />
                </x-ui.form-control>
                <x-ui.form-control label="Disabled" name="locked">
                    <x-ui.date-picker value="2026-12-12" disabled />
                </x-ui.form-control>
                <div class="cal-form__actions">
                    <x-ui.button type="submit" variant="primary">Save</x-ui.button>
                </div>
            </form>
        </section>

        <section aria-labelledby="day-title">
            <div class="cal-section-head">
                <div>
                    <h2 class="section-title" id="day-title" style="margin: 0">Day schedule by stylist</h2>
                    <p class="muted" style="margin: var(--space-1) 0 0">Saturday, December 12. Click empty time to book; lunch is blocked. Ana’s two overlapping clients sit side by side.</p>
                </div>
            </div>
            <x-ui.schedule :columns="$stylists" from="08:00" to="18:00" now="10:40" slots :closed="['ana' => $lunch, 'leo' => [['12:00', '13:00'], ['16:00', '18:00']], 'sam' => $lunch]"
                label="Saturday’s schedule by stylist" style="--schedule-max-height: 640px" data-day-schedule>
                @foreach ($day as $e)
                    <x-ui.schedule-event :column="$e[0]" :start="$e[1]" :end="$e[2]" :title="$e[3]" :meta="$e[4]"
                        :tone="$tone($e[5])" :muted="in_array($e[5], ['completed', 'cancelled'])"
                        :lane="$e[6] ?? 0" :lanes="$e[7] ?? 1" data-status="{{ $e[5] }}"
                        onclick="toast('{{ $e[3] }} · {{ BookingStatus::ALL[$e[5]]['label'] }}')" />
                @endforeach
            </x-ui.schedule>
        </section>

        <section aria-labelledby="week-title">
            <h2 class="section-title" id="week-title">Week view</h2>
            <x-ui.schedule :columns="$week" from="09:00" to="18:00" :closed="['2026-12-13' => [['09:00', '18:00']]]"
                label="Week of December 7" style="--schedule-col-min: 110px; --schedule-hour: 52px">
                @foreach ($weekEvents as $e)
                    <x-ui.schedule-event :column="$e[0]" :start="$e[1]" :end="$e[2]" :title="$e[3]" :meta="$e[4]"
                        :tone="$tone($e[5])" :muted="in_array($e[5], ['completed', 'cancelled'])" data-status="{{ $e[5] }}" />
                @endforeach
            </x-ui.schedule>
        </section>
    </div>

    <script>
        // Booking: show open times for the chosen day
        document.addEventListener("calendar:change", (event) => {
            const el = event.target;
            const fmt = (s, o) => new Intl.DateTimeFormat(undefined, o).format(new Date(s + "T12:00"));
            if (el.matches("[data-booking-calendar]")) {
                document.querySelector("[data-booking-day]").textContent = fmt(event.detail.date, { weekday: "long", month: "long", day: "numeric" });
                const slots = document.querySelector("[data-booking-slots]");
                slots.hidden = false;
                slots.querySelectorAll("[data-slot]").forEach((b) => b.setAttribute("aria-pressed", "false"));
            }
            if (el.matches("[data-range-calendar]")) {
                const { start, end } = event.detail;
                const days = start && end ? Math.round((new Date(end) - new Date(start)) / 864e5) + 1 : 0;
                document.querySelector("[data-range-output]").textContent = !start ? "Choose a start date."
                    : !end ? "Now choose the last day." : `${fmt(start, { month: "short", day: "numeric" })} – ${fmt(end, { month: "short", day: "numeric", year: "numeric" })} · ${days} days`;
            }
            if (el.matches("[data-multi-calendar]")) {
                const n = event.detail.dates.length;
                document.querySelector("[data-multi-output]").textContent = n ? `${n} day${n === 1 ? "" : "s"} chosen.` : "No days chosen.";
            }
        });
        document.addEventListener("click", (event) => {
            const slot = event.target.closest("[data-slot]");
            if (!slot) return;
            slot.parentElement.querySelectorAll("[data-slot]").forEach((b) => b.setAttribute("aria-pressed", String(b === slot)));
            toast(`Held ${slot.textContent.trim()} on ${document.querySelector("[data-booking-day]").textContent}`);
        });
        document.addEventListener("schedule:slot", (event) => {
            const who = event.target.closest(".schedule").querySelector(`.schedule__slot[data-column="${event.detail.column}"]`).getAttribute("aria-label").replace(/^Book (.*) at .*$/, "$1");
            const [h, m] = event.detail.time.split(":").map(Number);
            toast(`New booking with ${who} at ${(h % 12) || 12}:${String(m).padStart(2, "0")} ${h < 12 ? "AM" : "PM"}`);
        });
    </script>
</x-layout>
