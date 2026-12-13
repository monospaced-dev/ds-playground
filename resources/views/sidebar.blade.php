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
                    {{-- The account menu: actions and links behind the name, not a stack of buttons --}}
                    <x-ui.sidebar-account name="Ana Reyes" description="Owner">
                        <x-ui.menu-item onclick="toast('Profile isn’t part of the demo')">
                            <x-slot:icon><x-icon.user /></x-slot:icon>
                            Profile
                        </x-ui.menu-item>
                        <x-ui.menu-item :href="route('example')">
                            <x-slot:icon><x-icon.arrow-right /></x-slot:icon>
                            Booking site
                        </x-ui.menu-item>
                        <x-ui.menu-divider />
                        <x-ui.menu-heading>Theme</x-ui.menu-heading>
                        <x-ui.menu-item :checked="false" data-theme-option="light">
                            <x-slot:icon><x-icon.sun /></x-slot:icon>
                            Light
                        </x-ui.menu-item>
                        <x-ui.menu-item :checked="false" data-theme-option="dark">
                            <x-slot:icon><x-icon.moon /></x-slot:icon>
                            Dark
                        </x-ui.menu-item>
                        <x-ui.menu-item :checked="false" data-theme-option="system">
                            <x-slot:icon><x-icon.monitor /></x-slot:icon>
                            System
                        </x-ui.menu-item>
                        <x-ui.menu-divider />
                        <x-ui.menu-item :href="route('tabs')">
                            <x-slot:icon><x-icon.log-out /></x-slot:icon>
                            Back to the playground
                        </x-ui.menu-item>
                    </x-ui.sidebar-account>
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
