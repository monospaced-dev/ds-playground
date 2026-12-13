@php
    // A small staff app: which page is open comes from ?page=, so every link here works
    $page = request('page', 'schedule');
    $pages = [
        'dashboard' => ['Dashboard', 'home', 'How the studio is doing this week.'],
        'reports' => ['Reports', 'chart', 'Revenue, rebooking and no-shows.'],
        'schedule' => ['Schedule', 'calendar', 'Every stylist and station, today.'],
        'flow' => ['Today’s flow', 'activity', 'Who is in the chair, who is next.'],
        'clients' => ['Clients', 'users', 'Everyone who has booked with you.'],
        'waitlist' => ['Waitlist', 'list', 'People hoping for an opening.'],
        'messages' => ['Messages', 'message', 'Texts to and from clients.'],
        'time-off' => ['Time off', 'calendar-off', 'Requests to review.'],
        'hours' => ['Hours', 'clock', 'When the studio is open.'],
        'menu' => ['Menu', 'scissors', 'Services, prices and durations.'],
    ];
    $page = array_key_exists($page, $pages) ? $page : 'schedule';
    $item = fn (string $key) => route('sidebar', ['page' => $key]);
@endphp
<!DOCTYPE html>
<html lang="en" data-status-style="{{ \Monospaced\DesignSystem\Status::style() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sidebar · Design system</title>
    <x-ui.assets />
    <link rel="stylesheet" href="/css/playground.css">
</head>
<body class="shell-demo">
    <x-ui.app-shell>
        <x-slot:sidebar>
            <x-ui.sidebar label="Staff">
                <x-slot:header>
                    <a href="{{ route('sidebar') }}" class="brand">
                        <span class="brand-mark" aria-hidden="true"></span>
                        <span class="sidebar__label">Downtown Studio</span>
                    </a>
                </x-slot:header>

                <x-ui.sidebar-section title="Today">
                    @foreach (['schedule', 'flow'] as $key)
                        <x-ui.sidebar-item :href="$item($key)" :icon="$pages[$key][1]" :current="$page === $key">{{ $pages[$key][0] }}</x-ui.sidebar-item>
                    @endforeach
                </x-ui.sidebar-section>
                <x-ui.sidebar-section title="Clients">
                    <x-ui.sidebar-item :href="$item('clients')" icon="users" :current="$page === 'clients'">Clients</x-ui.sidebar-item>
                    <x-ui.sidebar-item :href="$item('waitlist')" icon="list" :current="$page === 'waitlist'" :count="3" count-label="waiting">Waitlist</x-ui.sidebar-item>
                    <x-ui.sidebar-item :href="$item('messages')" icon="message" :current="$page === 'messages'">Messages</x-ui.sidebar-item>
                </x-ui.sidebar-section>
                <x-ui.sidebar-section title="Team">
                    <x-ui.sidebar-item :href="$item('time-off')" icon="calendar-off" :current="$page === 'time-off'" :count="2" count-label="to review">Time off</x-ui.sidebar-item>
                    <x-ui.sidebar-item :href="$item('hours')" icon="clock" :current="$page === 'hours'">Hours</x-ui.sidebar-item>
                </x-ui.sidebar-section>
                <x-ui.sidebar-section title="Business">
                    @foreach (['dashboard', 'reports', 'menu'] as $key)
                        <x-ui.sidebar-item :href="$item($key)" :icon="$pages[$key][1]" :current="$page === $key">{{ $pages[$key][0] }}</x-ui.sidebar-item>
                    @endforeach
                </x-ui.sidebar-section>

                <x-slot:footer>
                    <x-ui.sidebar-account name="Ana Reyes" description="Owner" />
                    <div class="sidebar__label">
                        <x-ui.segmented-control label="Color mode" name="color_mode" size="small" block :options="[
                            'light' => ['label' => 'Light', 'icon' => 'sun', 'iconOnly' => true, 'attributes' => ['data-theme-option' => 'light']],
                            'dark' => ['label' => 'Dark', 'icon' => 'moon', 'iconOnly' => true, 'attributes' => ['data-theme-option' => 'dark']],
                            'system' => ['label' => 'System', 'icon' => 'monitor', 'iconOnly' => true, 'attributes' => ['data-theme-option' => 'system']],
                        ]" />
                    </div>
                    <x-ui.sidebar-section>
                        <x-ui.sidebar-item :href="route('tabs')" icon="log-out">Back to the playground</x-ui.sidebar-item>
                    </x-ui.sidebar-section>
                </x-slot:footer>
            </x-ui.sidebar>
        </x-slot:sidebar>

        <x-slot:topbar>
            <a href="{{ route('sidebar') }}" class="brand">
                <span class="brand-mark" aria-hidden="true"></span>
                <span>Downtown Studio</span>
            </a>
        </x-slot:topbar>

        <div class="shell-demo__page">
            <header class="shell-demo__header">
                <h1>{{ $pages[$page][0] }}</h1>
                <p>{{ $pages[$page][2] }}</p>
            </header>

            <x-ui.card title="How this page is built">
                <p>
                    <code>x-ui.app-shell</code> with an <code>x-ui.sidebar</code> of sections and items. Collapse
                    it with the button at the top (it remembers), hover the icons for names, and narrow the
                    window under 768px for the top bar and the slide-in menu.
                </p>
            </x-ui.card>

            <div class="shell-demo__grid">
                @foreach (['Appointments today' => 18, 'Waiting' => 3, 'Requests to review' => 2] as $label => $value)
                    <x-ui.card>
                        <p class="shell-demo__stat">{{ $value }}</p>
                        <p class="shell-demo__label">{{ $label }}</p>
                    </x-ui.card>
                @endforeach
            </div>
        </div>
    </x-ui.app-shell>
    <x-ui.toaster />
</body>
</html>
