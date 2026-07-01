<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoticesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed database
        $this->seed();
    }

    public function test_notices_page_is_accessible(): void
    {
        $response = $this->get('/notices');

        $response->assertStatus(200);
        $response->assertSee('Notices');
        $response->assertSee('School Board');
        $response->assertSee('Notices, Announcements');
        $response->assertSee('Circulars');
        $response->assertDontSee('Frequently Asked Questions');
        $response->assertDontSee('Interactive Parent Portal');
    }

    public function test_admin_can_access_edit_notices_page(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)
            ->get('/admin/pages/notices/edit');

        $response->assertStatus(200);
        $response->assertSee('Notices, Announcements');
        $response->assertSee('Circulars');
        $response->assertDontSee('Frequently Asked Questions');
    }

    public function test_admin_can_update_notices_page(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)
            ->post('/admin/pages/notices/update', [
                'sections' => [
                    'hero' => [
                        'title' => 'Updated Notices Title',
                        'subtitle' => 'Updated Notices Subtitle',
                    ],
                ]
            ]);

        $response->assertRedirect();
        
        $heroContent = PageContent::where('page_key', 'notices')
            ->where('section_key', 'hero')
            ->first()
            ->content;
            
        $this->assertEquals('Updated Notices Title', $heroContent['title']);
        $this->assertEquals('Updated Notices Subtitle', $heroContent['subtitle']);
    }

    public function test_admin_can_add_dynamic_notices(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)
            ->post('/admin/pages/notices/update', [
                'sections' => [
                    'resources' => [
                        'title' => 'Notices, Announcements & Circulars',
                        'links' => [
                            [
                                'title' => 'New Circular Item',
                                'desc' => 'Circular details',
                                'type' => 'Circular',
                                'date' => '2026-07-01',
                                'file_path' => 'documents/calendar.pdf'
                            ]
                        ]
                    ]
                ]
            ]);

        $response->assertRedirect();

        $resourcesContent = PageContent::where('page_key', 'notices')
            ->where('section_key', 'resources')
            ->first()
            ->content;

        $this->assertCount(1, $resourcesContent['links']);
        $this->assertEquals('New Circular Item', $resourcesContent['links'][0]['title']);
        $this->assertEquals('Circular', $resourcesContent['links'][0]['type']);
    }
}
