<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class SidebarTest extends TestCase
{
    private function flatten(string $html): string
    {
        return preg_replace('/\s+/', ' ', $html);
    }

    public function test_items_are_links_with_the_current_page_and_counts(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.sidebar-section title="Today">
                <x-ui.sidebar-item href="/staff" icon="calendar" current>Schedule</x-ui.sidebar-item>
                <x-ui.sidebar-item href="/staff/waitlist" icon="list" :count="3" count-label="waiting">Waitlist</x-ui.sidebar-item>
                <x-ui.sidebar-item href="/staff/messages" :count="0">Messages</x-ui.sidebar-item>
            </x-ui.sidebar-section>
        BLADE));

        $this->assertStringContainsString('<p class="sidebar__heading" id="sidebar-section-today">Today</p>', $html);
        $this->assertStringContainsString('<ul class="sidebar__list" aria-labelledby="sidebar-section-today" >', $html);
        $this->assertMatchesRegularExpression('/<a href="\/staff" class="sidebar__item" aria-current="page" data-sidebar-tip="Schedule" >/', $html);
        $this->assertStringContainsString('class="sidebar__icon" aria-hidden="true"', $html);
        $this->assertStringContainsString('<span class="sidebar__count">3<span class="sr-only"> waiting</span></span>', $html);
        $this->assertMatchesRegularExpression('/href="\/staff\/waitlist" class="sidebar__item" data-sidebar-tip="Waitlist"/', $html);
        // A zero count shows nothing
        $this->assertSame(1, substr_count($html, 'sidebar__count'));
    }

    public function test_an_item_without_href_is_a_button_that_keeps_its_attributes(): void
    {
        $html = $this->flatten(Blade::render('<x-ui.sidebar-section><x-ui.sidebar-item type="submit" form="sign-out" icon="log-out">Sign out</x-ui.sidebar-item></x-ui.sidebar-section>'));

        $this->assertStringContainsString('<ul class="sidebar__list" >', $html);
        $this->assertMatchesRegularExpression('/<button type="submit" class="sidebar__item" form="sign-out" data-sidebar-tip="Sign out" >/', $html);
        $this->assertStringNotContainsString('sidebar__heading', $html);
    }

    public function test_the_sidebar_names_its_nav_and_has_collapse_and_close_buttons(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.sidebar label="Staff">
                <x-slot:header><a href="/">Studio</a></x-slot:header>
                <x-ui.sidebar-item href="/a">A</x-ui.sidebar-item>
                <x-slot:footer><x-ui.sidebar-account name="Ana Reyes" description="Owner" /></x-slot:footer>
            </x-ui.sidebar>
        BLADE));

        $this->assertStringContainsString('<div id="sidebar" class="sidebar sidebar--collapsible" data-sidebar >', $html);
        $this->assertStringContainsString('<div class="sidebar__brand"><a href="/">Studio</a></div>', $html);
        $this->assertStringContainsString('<nav class="sidebar__nav" aria-label="Staff">', $html);
        $this->assertMatchesRegularExpression('/class="[^"]*sidebar__collapse"[^>]*aria-label="Collapse sidebar" aria-controls="sidebar" aria-expanded="true" data-sidebar-collapse/', $html);
        $this->assertMatchesRegularExpression('/class="[^"]*sidebar__close" aria-label="Close menu" data-sidebar-close/', $html);
        $this->assertStringContainsString('<div class="sidebar-account" data-sidebar-tip="Ana Reyes">', $html);
        $this->assertStringContainsString('<span class="sidebar-account__description">Owner</span>', $html);

        $fixed = $this->flatten(Blade::render('<x-ui.sidebar label="Main" id="nav" :collapsible="false" />'));
        $this->assertStringContainsString('<div id="nav" class="sidebar" data-sidebar >', $fixed);
        $this->assertStringNotContainsString('data-sidebar-collapse', $fixed);
    }

    public function test_an_account_with_items_is_a_button_that_opens_its_menu(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.sidebar-account name="Ana Reyes" description="Owner">
                <x-ui.menu-item href="/profile">Profile</x-ui.menu-item>
                <x-ui.menu-item type="submit" form="sign-out">Sign out</x-ui.menu-item>
            </x-ui.sidebar-account>
        BLADE));

        $this->assertStringContainsString('<button type="button" class="sidebar-account sidebar-account--menu" popovertarget="account-menu" data-sidebar-tip="Ana Reyes">', $html);
        $this->assertStringContainsString('class="sidebar-account__chevron sidebar__label" aria-hidden="true"', $html);
        $this->assertMatchesRegularExpression('/<div id="account-menu" popover role="menu" class="menu" data-placement="right-end" aria-label="Account" >/', $html);
        $this->assertStringContainsString('<a href="/profile" role="menuitem"', $html);
        $this->assertMatchesRegularExpression('/role="menuitem" tabindex="-1" class="menu__item" form="sign-out"/', $html);
    }

    public function test_checked_menu_items_are_a_radio_set_with_a_check_mark(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.menu id="theme" label="Theme">
                <x-ui.menu-item :checked="true" data-theme-option="light">Light</x-ui.menu-item>
                <x-ui.menu-item :checked="false" data-theme-option="dark">Dark</x-ui.menu-item>
                <x-ui.menu-item>Plain</x-ui.menu-item>
            </x-ui.menu>
        BLADE));

        $this->assertMatchesRegularExpression('/role="menuitemradio" tabindex="-1"\s+aria-checked="true"\s+class="menu__item menu__item--checkable" data-theme-option="light"/', $html);
        $this->assertMatchesRegularExpression('/role="menuitemradio" tabindex="-1"\s+aria-checked="false"/', $html);
        $this->assertSame(2, substr_count($html, 'class="menu__check"'));
        $this->assertMatchesRegularExpression('/role="menuitem" tabindex="-1"\s+class="menu__item"\s*>/', $html);
    }

    public function test_the_app_shell_has_a_skip_link_a_menu_button_and_a_main_landmark(): void
    {
        $html = $this->flatten(Blade::render(<<<'BLADE'
            <x-ui.app-shell sidebar-id="nav">
                <x-slot:sidebar><x-ui.sidebar label="Main" id="nav" /></x-slot:sidebar>
                <x-slot:topbar>Studio</x-slot:topbar>
                Page
            </x-ui.app-shell>
        BLADE));

        $this->assertStringContainsString('<div class="app-shell" data-app-shell>', $html);
        $this->assertStringContainsString('<a href="#main" class="app-shell__skip">Skip to content</a>', $html);
        $this->assertMatchesRegularExpression('/aria-label="Menu" aria-controls="nav" aria-expanded="false" data-sidebar-open/', $html);
        $this->assertStringContainsString('<div class="app-shell__topbar-content">Studio</div>', $html);
        $this->assertStringContainsString('<div class="app-shell__backdrop" data-sidebar-backdrop hidden></div>', $html);
        $this->assertStringContainsString('<main id="main" class="app-shell__main" tabindex="-1"> Page </main>', $html);
        // The sidebar sits between the top bar and the page
        $this->assertLessThan(strpos($html, '<main'), strpos($html, 'id="nav"'));
    }

    public function test_the_saved_collapsed_choice_is_applied_before_first_paint(): void
    {
        $html = Blade::render('<x-ui.assets />');

        $this->assertStringContainsString("localStorage.getItem('ds-sidebar') === 'collapsed'", $html);
        $this->assertStringContainsString("setAttribute('data-sidebar-collapsed', '')", $html);
    }

    public function test_the_demo_page_marks_the_page_from_the_query(): void
    {
        $this->get('/sidebar?page=clients')
            ->assertOk()
            ->assertSee('<nav class="sidebar__nav" aria-label="Staff">', false)
            ->assertSeeInOrder(['href="'.route('sidebar', ['page' => 'clients']).'"', 'aria-current="page"'], false)
            ->assertSee('<h1>Clients</h1>', false);
    }
}
