@php
    use App\Support\BookingStatus;

    // The playground's "today", so the page looks the same whenever you open it
    $today = '2026-12-12';

    // Availability for the booking calendar: a dot per day, read out to screen readers.
    // The same numbers decide how many times each day loads (App\Support\DemoSlots).
    $availability = \App\Support\DemoSlots::marks();
    $fullyBooked = \App\Support\DemoSlots::FULLY_BOOKED;

    $stylists = [
        'ana' => ['label' => 'Ana Reyes', 'meta' => '5 booked', 'avatar' => 'Ana Reyes'],
        'leo' => ['label' => 'Leo Park', 'meta' => '2 booked', 'avatar' => 'Leo Park'],
        'sam' => ['label' => 'Sam Diaz', 'meta' => '2 booked', 'avatar' => 'Sam Diaz'],
    ];
    // Saturday's appointments, shared with Preview and the appointment drawer
    $day = \App\Support\DemoDay::all();
    $tone = fn (string $status) => BookingStatus::tone($status);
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
        <section class="card card--padded" aria-labelledby="book-title">
            <h2 class="section-title" id="book-title">Booking: pick a day, then a time</h2>
            <div class="cal-booking">
                <x-ui.calendar name="booking_date" :value="$today" :today="$today" :min="$today" max="2027-02-28"
                    :disabled-weekdays="[0]" :disabled="$fullyBooked" :marks="$availability"
                    label="Choose an appointment date" data-booking-calendar />
                <div class="cal-booking__times">
                    <p class="cal-booking__day" data-booking-day>Saturday, December 12</p>
                    <div data-booking-slots>
                        @include('partials.time-slots', ['date' => $today])
                    </div>
                    <div class="cal-legend" aria-hidden="true">
                        <span class="calendar__mark calendar__mark--success cal-legend__dot"></span><span>Open</span>
                        <span class="calendar__mark calendar__mark--attention cal-legend__dot"></span><span>Almost full</span>
                        <span class="cal-legend__struck" aria-hidden="true">19</span><span>Fully booked or closed</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="card card--padded" aria-labelledby="slots-title">
            <h2 class="section-title" id="slots-title">Time slots</h2>
            <div class="cal-slots-demo">
                <x-ui.time-slots label="Chosen, with nearly-full and booked times" name="demo_time" value="11:30" :duration="45"
                    from="09:00" to="18:00" every="30" :booked="['09:00', '10:00', '10:30', '13:00', '13:30', '15:00']" :limited="['11:00' => 1, '16:30' => 2]"
                    hint="Booked times stay in place, struck through, so the day still reads in order." />
                <div class="stack" style="gap: var(--space-6)">
                    <x-ui.time-slots label="Short list, booked times left out" name="demo_short" :group="false" hide-booked
                        :slots="['12:00', '12:45', '14:30', '16:00']" :booked="['12:45']" />
                    <x-ui.time-slots label="With an error" name="demo_error" error="Pick a time to book." :group="false" :slots="['09:30', '10:15', '11:00']" />
                    <div>
                        <x-ui.time-slots label="Nothing open" name="demo_none" :slots="['09:00', '09:30']" :booked="['09:00', '09:30']" />
                    </div>
                    <div>
                        <p class="tb-demo-label">Fails to load</p>
                        <div data-broken-slots><x-ui.button size="small" onclick="dsTimeSlots.load(this.parentElement, '/calendar/slots?date=nope')">Load times</x-ui.button></div>
                    </div>
                </div>
            </div>
        </section>

        <div class="cal-pair">
            <section class="card card--padded" aria-labelledby="range-title">
                <h2 class="section-title" id="range-title">Range: time off</h2>
                <x-ui.calendar name="time_off" mode="range" :today="$today" :value="['start' => '2026-12-21', 'end' => '2026-12-26']" data-range-calendar />
                <p class="muted cal-output" data-range-output>Dec 21 – Dec 26, 2026 · 6 days</p>
            </section>

            <section class="card card--padded" aria-labelledby="multi-title">
                <h2 class="section-title" id="multi-title">Several dates: Leo’s days off</h2>
                <x-ui.calendar name="days_off" mode="multiple" :today="$today" week-start="1"
                    :value="['2026-12-14', '2026-12-15', '2026-12-28']" data-multi-calendar />
                <p class="muted cal-output" data-multi-output>3 days chosen. Weeks start on Monday here.</p>
            </section>
        </div>

        <section class="card card--padded" aria-labelledby="picker-title">
            <h2 class="section-title" id="picker-title">Date picker in a form</h2>
            <form method="POST" action="{{ route('calendar.store') }}" class="cal-form" novalidate>
                @csrf
                <x-ui.form-control label="Appointment date" name="date" hint="Closed Sundays.">
                    <x-ui.date-picker :today="$today" :min="$today" :disabled-weekdays="[0]" :disabled-dates="$fullyBooked" :marks="$availability" />
                </x-ui.form-control>
                <x-ui.form-control label="Consultation" name="consultation" optional hint="A day and a time. 11:00 and 2:30 are taken.">
                    <x-ui.date-picker time :today="$today" :min="$today" :disabled-weekdays="[0]" min-time="09:00" max-time="17:00"
                        :disabled-times="['11:00', '14:30']" />
                </x-ui.form-control>
                <x-ui.form-control label="Block off" name="block" optional hint="A day, and from when to when.">
                    <x-ui.date-picker time-range :today="$today" :min="$today" step="15"
                        :value="['start' => '2026-12-15T10:30', 'end' => '2026-12-15T12:30']" />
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
                    <p class="muted" style="margin: var(--space-1) 0 0">Saturday, December 12. Click an appointment for its details, or empty time to book; lunch is blocked. Ana’s two overlapping clients sit side by side.</p>
                </div>
            </div>
            <x-ui.schedule :columns="$stylists" from="08:00" to="18:00" now="10:40" slots :closed="['ana' => $lunch, 'leo' => [['12:00', '13:00'], ['16:00', '18:00']], 'sam' => $lunch]"
                label="Saturday’s schedule by stylist" style="--schedule-max-height: 640px" data-day-schedule>
                @foreach ($day as $a)
                    <x-ui.schedule-event :column="$a['stylist']" :start="$a['start']" :end="$a['end']" :title="$a['client']" :meta="$a['service']"
                        :tone="$tone($a['status'])" :muted="in_array($a['status'], ['completed', 'cancelled'])"
                        :lane="$a['lane']" :lanes="$a['lanes']" data-status="{{ $a['status'] }}"
                        command="show-modal" commandfor="appointment"
                        data-drawer-src="{{ route('appointments.show', $a['id']) }}" data-drawer-title="{{ $a['client'] }}" />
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

    <x-ui.drawer id="appointment" title="Appointment" />

    <script>
        // Booking: show open times for the chosen day
        document.addEventListener("calendar:change", (event) => {
            const el = event.target;
            const fmt = (s, o) => new Intl.DateTimeFormat(undefined, o).format(new Date(s + "T12:00"));
            if (el.matches("[data-booking-calendar]")) {
                document.querySelector("[data-booking-day]").textContent = fmt(event.detail.date, { weekday: "long", month: "long", day: "numeric" });
                dsTimeSlots.load(document.querySelector("[data-booking-slots]"), "{{ route('calendar.slots') }}?date=" + event.detail.date);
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
        document.addEventListener("change", (event) => {
            if (!event.target.matches("[data-booking-slots] .time-slot__input")) return;
            const label = event.target.closest(".time-slot").querySelector(".time-slot__time").textContent;
            toast(`Held ${label} on ${document.querySelector("[data-booking-day]").textContent}`);
        });
        document.addEventListener("schedule:slot", (event) => {
            const who = event.target.closest(".schedule").querySelector(`.schedule__slot[data-column="${event.detail.column}"]`).getAttribute("aria-label").replace(/^Book (.*) at .*$/, "$1");
            const [h, m] = event.detail.time.split(":").map(Number);
            toast(`New booking with ${who} at ${(h % 12) || 12}:${String(m).padStart(2, "0")} ${h < 12 ? "AM" : "PM"}`);
        });
    </script>
</x-layout>
