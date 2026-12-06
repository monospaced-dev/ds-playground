@php
    $appointments = \App\Support\DemoDay::all();
    $byStatus = [
        'Waiting' => ['pending', 'confirmed', 'deposit_due'],
        'Here now' => ['checked_in', 'in_service'],
        'Done' => ['completed', 'no_show', 'cancelled'],
    ];
@endphp

<x-layout title="Navigation">
    <h1 class="page-title">Navigation</h1>
    <p class="page-lead">Tabs label sections of one thing. A segmented control picks a setting or a view. A stepper shows where you are in a task, and pagination moves through a long list.</p>

    <div class="stack">
        <section class="card card--padded" aria-labelledby="sections-title">
            <h2 class="section-title" id="sections-title">Tabs for sections</h2>
            <div class="tb-profile">
                <x-ui.avatar name="Maria Lopez" size="large" />
                <div>
                    <p><strong>Maria Lopez</strong></p>
                    <p class="muted">(210) 555-0142 · client since 2023</p>
                </div>
            </div>
            <x-ui.tabs label="Client" selected="overview" :tabs="[
                'overview' => 'Overview',
                'appointments' => ['label' => 'Appointments', 'count' => 12],
                'notes' => ['label' => 'Notes', 'count' => 2],
                'invoices' => ['label' => 'Invoices', 'disabled' => true],
            ]">
                <x-slot:overview>
                    <div class="tb-stats">
                        <div class="tb-stat"><span class="muted">Visits</span><strong>12</strong></div>
                        <div class="tb-stat"><span class="muted">Spent</span><strong>$1,040</strong></div>
                        <div class="tb-stat"><span class="muted">Usual</span><strong>Color</strong></div>
                        <div class="tb-stat"><span class="muted">No-shows</span><strong>0</strong></div>
                    </div>
                </x-slot:overview>
                <x-slot:appointments>
                    <ul class="tb-rows">
                        <li><span>Color with Ana Reyes</span><span class="muted tabular-nums">Sat, Dec 12</span></li>
                        <li><span>Color with Ana Reyes</span><span class="muted tabular-nums">Sat, Nov 14</span></li>
                        <li><span>Blowout with Leo Park</span><span class="muted tabular-nums">Fri, Oct 23</span></li>
                    </ul>
                </x-slot:appointments>
                <x-slot:notes>
                    <ul class="tb-rows">
                        <li><span>Allergic to PPD; use the ammonia-free line.</span><span class="muted">Ana</span></li>
                        <li><span>Coffee, oat milk.</span><span class="muted">Leo</span></li>
                    </ul>
                </x-slot:notes>
            </x-ui.tabs>
            <p class="muted" style="margin: var(--space-4) 0 0; font-size: var(--text-small-size)">Click a tab, or focus one and use Left/Right, Home and End. Invoices is disabled and gets skipped. Open an appointment on the Preview page to see tabs inside a drawer.</p>
        </section>

        <section class="card card--padded" aria-labelledby="pages-title">
            <h2 class="section-title" id="pages-title">Tabs for pages</h2>
            <p class="muted" style="margin-top: 0">When every tab has a link, it's navigation: a <code>&lt;nav&gt;</code> of links, with the current page marked. Each one reloads the page here.</p>
            <x-ui.tabs label="Calendar views" :selected="$view" :tabs="[
                'day' => ['label' => 'Day', 'icon' => 'calendar', 'href' => route('tabs', ['view' => 'day'])],
                'week' => ['label' => 'Week', 'icon' => 'columns', 'href' => route('tabs', ['view' => 'week'])],
                'month' => ['label' => 'Month', 'icon' => 'list', 'href' => route('tabs', ['view' => 'month'])],
            ]" />
            <p style="margin: var(--space-4) 0 0">Showing the <strong>{{ $view }}</strong> view.</p>
        </section>

        <section class="card card--padded" aria-labelledby="seg-title">
            <h2 class="section-title" id="seg-title">Segmented control</h2>

            <div class="tb-toolbar">
                <x-ui.segmented-control label="Period" size="small" :value="$range" :options="[
                    'today' => ['label' => 'Today', 'href' => route('tabs', ['range' => 'today'])],
                    'week' => ['label' => 'This week', 'href' => route('tabs', ['range' => 'week'])],
                    'month' => ['label' => 'This month', 'href' => route('tabs', ['range' => 'month'])],
                ]" />
                <x-ui.segmented-control label="Layout" name="layout" value="board" :options="[
                    'list' => ['label' => 'List', 'icon' => 'list'],
                    'board' => ['label' => 'Board', 'icon' => 'columns'],
                ]" data-layout-switch />
            </div>

            <div data-layout="board" class="tb-board">
                @foreach ($byStatus as $column => $statuses)
                    <div class="tb-board__col">
                        <h3>{{ $column }}</h3>
                        @foreach ($appointments as $a)
                            @if (in_array($a['status'], $statuses))
                                <div class="tb-board__card">{{ $a['client'] }}<span>{{ $a['time'] }} · {{ $a['service'] }}</span></div>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>
            <ul data-layout="list" class="tb-rows" hidden>
                @foreach ($appointments as $a)
                    <li><span>{{ $a['client'] }} · {{ $a['service'] }}</span><span class="muted tabular-nums">{{ $a['time'] }}</span></li>
                @endforeach
            </ul>
            <p class="muted" style="margin: var(--space-4) 0 0; font-size: var(--text-small-size)">The period is links (it reloads with <code>?range={{ $range }}</code>). The layout switches here without reloading.</p>
        </section>

        <section class="card card--padded" aria-labelledby="stepper-title">
            <h2 class="section-title" id="stepper-title">Stepper</h2>
            @php
                $labels = ['service' => 'Service', 'stylist' => 'Stylist', 'time' => 'Time', 'confirm' => 'Confirm'];
                $answers = ['service' => 'Color', 'stylist' => 'Ana Reyes', 'time' => 'Sat 9:30 AM'];
                $at = array_search($step, $steps);
                $flow = [];
                foreach ($steps as $i => $k) {
                    $flow[$k] = ['label' => $labels[$k], 'href' => route('tabs', ['step' => $k]).'#stepper-title', 'description' => $i < $at ? ($answers[$k] ?? null) : null];
                }
                $prev = $steps[$at - 1] ?? null;
                $next = $steps[$at + 1] ?? null;
            @endphp
            <div class="nv-flow">
                <x-ui.stepper label="Booking progress" :steps="$flow" :current="$step" />
                <div class="nv-flow__panel">
                    <p><strong>{{ $labels[$step] }}</strong> goes here. Finished steps show what was picked and link back to change it.</p>
                </div>
                <div class="nv-flow__actions">
                    @if ($prev)
                        <x-ui.button :href="route('tabs', ['step' => $prev]).'#stepper-title'">
                            <x-slot:leading><x-icon.chevron-left /></x-slot:leading>
                            Back
                        </x-ui.button>
                    @else
                        <span></span>
                    @endif
                    @if ($next)
                        <x-ui.button variant="primary" :href="route('tabs', ['step' => $next]).'#stepper-title'">Continue to {{ strtolower($labels[$next]) }}</x-ui.button>
                    @else
                        <x-ui.button variant="primary" onclick="toast('Booked')">Book appointment</x-ui.button>
                    @endif
                </div>
            </div>
            <div style="margin-top: var(--space-6); max-width: 320px">
                <p class="tb-demo-label">Vertical, for a sidebar or a long setup</p>
                <x-ui.stepper label="Salon setup" orientation="vertical" current="hours" :steps="[
                    'profile' => ['label' => 'Salon profile', 'description' => 'Downtown Studio'],
                    'staff' => ['label' => 'Add your team', 'description' => '3 stylists'],
                    'hours' => ['label' => 'Opening hours'],
                    'payments' => ['label' => 'Take payments'],
                ]" />
            </div>
            <p class="muted" style="margin: var(--space-4) 0 0; font-size: var(--text-small-size)">On a phone-width window, the horizontal one becomes “Step 3 of 4 · Time” over a progress bar.</p>
        </section>

        <section class="card card--padded" aria-labelledby="pagination-title">
            <h2 class="section-title" id="pagination-title">Pagination</h2>
            <ul class="nv-clients">
                @foreach ($clientPages as [$name, $phone, $last])
                    <li><x-ui.avatar :name="$name" size="small" decorative /><span>{{ $name }}</span><span>{{ $phone }}</span></li>
                @endforeach
            </ul>
            <x-ui.pagination :paginator="$clientPages" noun="client" label="Client pages" />
            <div style="margin-top: var(--space-5)">
                <p class="tb-demo-label">Compact</p>
                <x-ui.pagination :paginator="$clientPages" noun="client" compact :summary="false" label="Client pages, compact" />
            </div>
            <p class="muted" style="margin: var(--space-4) 0 0; font-size: var(--text-small-size)">The Data table below the badges uses it too, and keeps its filter and sort as you page.</p>
        </section>

        <section class="card card--padded" aria-labelledby="form-title">
            <h2 class="section-title" id="form-title">In a form</h2>
            <form method="POST" action="{{ route('tabs.store') }}" class="tb-grid">
                @csrf
                <div>
                    <p class="tb-demo-label" id="reminder-label">Reminders</p>
                    <x-ui.segmented-control label="Reminders" name="reminder" value="day" block :options="[
                        'day' => 'A day before',
                        'hours' => '2 hours before',
                        'off' => 'Off',
                    ]" />
                </div>
                <div>
                    <p class="tb-demo-label">Rows</p>
                    <x-ui.segmented-control label="Rows" name="density" value="comfortable" :options="[
                        'comfortable' => 'Comfortable',
                        'compact' => 'Compact',
                        'dense' => ['label' => 'Dense', 'disabled' => true],
                    ]" />
                </div>
                <div style="grid-column: 1 / -1">
                    <x-ui.button type="submit" variant="primary">Save</x-ui.button>
                </div>
            </form>
            <p class="muted" style="margin: var(--space-4) 0 0; font-size: var(--text-small-size)">These are radio buttons underneath: Tab into one, then use the arrow keys. Dense is disabled. The color mode switch in the header is the small, icon-only kind.</p>
        </section>
    </div>

    <script>
        document.addEventListener("change", (event) => {
            if (!event.target.closest("[data-layout-switch]")) return;
            document.querySelectorAll("[data-layout]").forEach((el) => { el.hidden = el.dataset.layout !== event.target.value; });
        });
    </script>
</x-layout>
