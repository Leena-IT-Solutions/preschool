<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed database
        $this->seed();
    }

    public function test_admin_can_access_edit_settings_page(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)
            ->get('/admin/settings');

        $response->assertStatus(200);
        $response->assertSee('Campus Map');
        $response->assertSee('Google Map Link / Embed URL');
        $response->assertSee('Office Timing Hours');
    }

    public function test_admin_can_update_map_and_office_hours_settings(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)
            ->post('/admin/settings/update', [
                'school_name' => 'Graceheart Preschool Test',
                'contact_email' => 'test@graceheart.edu.in',
                'contact_phone' => '+91 99999 88888',
                'address' => 'Test Address 123',
                'google_map_url' => 'https://maps.google.com/test-map-embed-url',
                'office_hours' => "Mon - Fri: 9:00 AM - 4:00 PM\nSaturday: Closed",
            ]);

        $response->assertRedirect();
        
        $settings = SiteSetting::first();
        $this->assertEquals('https://maps.google.com/test-map-embed-url', $settings->google_map_url);
        $this->assertEquals("Mon - Fri: 9:00 AM - 4:00 PM\nSaturday: Closed", $settings->office_hours);
    }

    public function test_contact_page_renders_map_and_office_hours(): void
    {
        $settings = SiteSetting::first();
        $settings->update([
            'google_map_url' => 'https://maps.google.com/test-dynamic-map-url',
            'office_hours' => "Test Weekday Hours: 10AM - 2PM\nTest Weekend Hours: Closed",
        ]);

        $response = $this->get('/contact');

        $response->assertStatus(200);
        // Assert it sees dynamic map URL in iframe
        $response->assertSee('https://maps.google.com/test-dynamic-map-url');
        // Assert it sees office hours
        $response->assertSee('Test Weekday Hours: 10AM - 2PM');
        $response->assertSee('Test Weekend Hours: Closed');
    }
}
