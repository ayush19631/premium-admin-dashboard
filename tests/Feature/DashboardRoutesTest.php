<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardRoutesTest extends TestCase
{
    public function test_dashboard_page_returns_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Welcome back');
    }

    public function test_services_page_returns_successful_response(): void
    {
        $response = $this->get('/services');

        $response->assertStatus(200);
        $response->assertSee('Services Management');
        $response->assertSee('Web Hosting');
    }

    public function test_profile_page_returns_successful_response(): void
    {
        $response = $this->get('/profile');

        $response->assertStatus(200);
        $response->assertSee('My Profile');
        $response->assertSee('Ayush Kumar');
    }

    public function test_settings_page_returns_successful_response(): void
    {
        $response = $this->get('/settings');

        $response->assertStatus(200);
        $response->assertSee('Settings');
        $response->assertSee('Notifications');
    }

    public function test_logout_redirects_to_dashboard(): void
    {
        $response = $this->post('/logout');

        $response->assertRedirect(route('dashboard'));
    }

    public function test_sidebar_navigation_links_present_on_dashboard(): void
    {
        $response = $this->get('/');

        $response->assertSee('Dashboard');
        $response->assertSee('Services');
        $response->assertSee('My Profile');
        $response->assertSee('Settings');
        $response->assertSee('Logout');
    }
}
