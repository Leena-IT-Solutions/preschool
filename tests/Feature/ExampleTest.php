<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Test that enrollment text is visible on home page and editable by admin.
     */
    public function test_enrollment_text_is_visible_and_editable_by_admin(): void
    {
        // 1. Assert default enrollment text is visible on the homepage
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Enrolling for Academic Year 2026-2027');

        // 2. Log in as admin and visit home page editor
        $admin = \App\Models\User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/pages/home/edit');
        $response->assertStatus(200);
        $response->assertSee('sections[hero][enrollment_text]');

        // 3. Update the enrollment text
        $response = $this->actingAs($admin)->post('/admin/pages/home/update', [
            'sections' => [
                'hero' => [
                    'enrollment_text' => 'Enrolling for Academic Year 2027-2028 Test',
                    'title' => 'Updated Hero Title',
                    'subtitle' => 'Updated Hero Subtitle',
                    'cta_text' => 'Enroll Now',
                    'cta_link' => '/admission',
                ]
            ]
        ]);
        $response->assertRedirect();

        // 4. Verify updated enrollment text is visible on the homepage
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Enrolling for Academic Year 2027-2028 Test');
    }

    /**
     * Test that guests cannot update content inline.
     */
    public function test_guest_cannot_update_content_inline(): void
    {
        $response = $this->postJson('/admin/pages/home/inline-update', [
            'section_key' => 'hero',
            'field' => 'title',
            'value' => 'Hacker Update',
        ]);

        $response->assertRedirect(route('admin.login'));
    }

    /**
     * Test that admin can update content inline, including nested fields.
     */
    public function test_admin_can_update_content_inline(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();

        // 1. Update top-level field (title) in hero section
        $response = $this->actingAs($admin)->postJson('/admin/pages/home/inline-update', [
            'section_key' => 'hero',
            'field' => 'title',
            'value' => 'Beautiful Magic Learning Spaces!',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verify on home page
        $this->get('/')->assertSee('Beautiful Magic Learning Spaces!');

        // 2. Update nested field (items.0.title) in values section
        $response = $this->actingAs($admin)->postJson('/admin/pages/home/inline-update', [
            'section_key' => 'values',
            'field' => 'items.0.title',
            'value' => 'Super Playful Learning',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verify on home page
        $this->get('/')->assertSee('Super Playful Learning');
    }

    /**
     * Test that admin can update content inline on all other public pages.
     */
    public function test_admin_can_update_content_inline_on_all_pages(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();

        // 1. About Page
        $response = $this->actingAs($admin)->postJson('/admin/pages/about/inline-update', [
            'section_key' => 'hero',
            'field' => 'title',
            'value' => 'New About Story',
        ]);
        $response->assertStatus(200);
        $this->get('/about')->assertSee('New About Story');

        // 2. Learning Approach Page
        $response = $this->actingAs($admin)->postJson('/admin/pages/learning-approach/inline-update', [
            'section_key' => 'hero',
            'field' => 'title',
            'value' => 'New How We Teach',
        ]);
        $response->assertStatus(200);
        $this->get('/learning-approach')->assertSee('New How We Teach');

        // 3. Facilities Page
        $response = $this->actingAs($admin)->postJson('/admin/pages/facilities/inline-update', [
            'section_key' => 'hero',
            'field' => 'title',
            'value' => 'New Campus Facilities',
        ]);
        $response->assertStatus(200);
        $this->get('/facilities')->assertSee('New Campus Facilities');

        // 4. Admission Page
        $response = $this->actingAs($admin)->postJson('/admin/pages/admission/inline-update', [
            'section_key' => 'hero',
            'field' => 'title',
            'value' => 'New Join Graceheart',
        ]);
        $response->assertStatus(200);
        $this->get('/admission')->assertSee('New Join Graceheart');

        // 5. Notices Page
        $response = $this->actingAs($admin)->postJson('/admin/pages/notices/inline-update', [
            'section_key' => 'hero',
            'field' => 'title',
            'value' => 'New School Bulletins',
        ]);
        $response->assertStatus(200);
        $this->get('/notices')->assertSee('New School Bulletins');

        // 6. Contact Page
        $response = $this->actingAs($admin)->postJson('/admin/pages/contact/inline-update', [
            'section_key' => 'hero',
            'field' => 'title',
            'value' => 'New Contact Channels',
        ]);
        $response->assertStatus(200);
        $this->get('/contact')->assertSee('New Contact Channels');
    }

    /**
     * Test that the admission page program name links to home page edit programs
     * and shows the details saved on the home page.
     */
    public function test_admission_page_links_programs_to_home_page_programs(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();

        // 1. Update program name on Home Page
        $response = $this->actingAs($admin)->postJson('/admin/pages/home/inline-update', [
            'section_key' => 'programs',
            'field' => 'items.0.name',
            'value' => 'Magic Toddler Group',
        ]);
        $response->assertStatus(200);

        // 2. Verify on public Admission Page that "Magic Toddler Group" is displayed
        $this->get('/admission')->assertSee('Magic Toddler Group');

        // 3. Verify on admin Admission edit page that the link is present
        $response = $this->actingAs($admin)->get('/admin/pages/admission/edit');
        $response->assertStatus(200);
        $response->assertSee('Magic Toddler Group');
        $response->assertSee(route('admin.pages.edit', 'home') . '#programs');
    }

    /**
     * Test that admin can upload an image inline.
     */
    public function test_admin_can_upload_image_inline(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();

        // Use Laravel's UploadedFile fake to test the upload
        \Illuminate\Support\Facades\Storage::fake('public');
        $file = \Illuminate\Http\UploadedFile::fake()->image('director_photo.jpg');

        $response = $this->actingAs($admin)->postJson('/admin/pages/about/inline-update', [
            'section_key' => 'director',
            'field' => 'image_path',
            'file' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $data = $response->json();
        $this->assertArrayHasKey('url', $data);

        // Verify the file was stored on the fake disk
        $filePath = str_replace(asset('storage') . '/', '', $data['url']);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($filePath);

        // Verify facilities page inline image upload works
        $facilityFile = \Illuminate\Http\UploadedFile::fake()->image('facility_photo.jpg');
        $response = $this->actingAs($admin)->postJson('/admin/pages/facilities/inline-update', [
            'section_key' => 'items',
            'field' => 'list.0.image_path',
            'file' => $facilityFile,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $data = $response->json();
        $this->assertArrayHasKey('url', $data);
        $facilityFilePath = str_replace(asset('storage') . '/', '', $data['url']);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($facilityFilePath);

        // Verify notices page inline document file upload works
        $noticeFile = \Illuminate\Http\UploadedFile::fake()->create('circular.pdf', 200, 'application/pdf');
        $response = $this->actingAs($admin)->postJson('/admin/pages/notices/inline-update', [
            'section_key' => 'resources',
            'field' => 'links.0.file_path',
            'file' => $noticeFile,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $data = $response->json();
        $this->assertArrayHasKey('url', $data);
        $noticeFilePath = str_replace(asset('storage') . '/', '', $data['url']);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($noticeFilePath);
    }
}
