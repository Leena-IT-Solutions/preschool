<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_seo_meta_tags_on_home_page(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Core tags
        $response->assertSee('<meta name="description" content="Nurturing young minds with a play-based curriculum. Explore our early learning programs, kindergarten, and childcare options.">', false);
        $response->assertSee('<meta name="keywords" content="preschool, kindergarten, play school, early learning, child care, daycare, bangalore preschool">', false);
        $response->assertSee('<link rel="canonical" href="http://localhost">', false);

        // Open Graph
        $response->assertSee('<meta property="og:title" content="Nurturing Young Minds | Graceheart Preschool">', false);
        $response->assertSee('<meta property="og:description" content="Nurturing young minds with a play-based curriculum. Explore our early learning programs, kindergarten, and childcare options.">', false);

        // Twitter
        $response->assertSee('<meta property="twitter:title" content="Nurturing Young Minds | Graceheart Preschool">', false);
        $response->assertSee('<meta property="twitter:description" content="Nurturing young minds with a play-based curriculum. Explore our early learning programs, kindergarten, and childcare options.">', false);
    }

    public function test_seo_meta_tags_on_about_page(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);

        // Core tags
        $response->assertSee('<meta name="description" content="Learn about Graceheart Preschool&#039;s mission, values, history, and meet our team of dedicated early childhood educators.">', false);
        $response->assertSee('<meta name="keywords" content="about graceheart, preschool philosophy, early educators, daycare teaching team, school values">', false);
        $response->assertSee('<link rel="canonical" href="http://localhost/about">', false);
    }

    public function test_seo_meta_tags_on_learning_approach_page(): void
    {
        $response = $this->get('/learning-approach');
        $response->assertStatus(200);

        // Core tags
        $response->assertSee('<meta name="description" content="Discover our playful and structured learning approach. Learn how we foster cognitive, emotional, and social development in early learners.">', false);
        $response->assertSee('<meta name="keywords" content="early curriculum, play-based learning, cognitive development, sensory learning, kindergarten syllabus">', false);
        $response->assertSee('<link rel="canonical" href="http://localhost/learning-approach">', false);
    }

    public function test_seo_meta_tags_on_facilities_page(): void
    {
        $response = $this->get('/facilities');
        $response->assertStatus(200);

        // Core tags
        $response->assertSee('<meta name="description" content="Explore our child-friendly campus facilities, including modern classrooms, sensory gardens, play areas, and secure environments.">', false);
        $response->assertSee('<meta name="keywords" content="school infrastructure, indoor playground, sensory garden, child safety, smart classrooms, preschool campus">', false);
        $response->assertSee('<link rel="canonical" href="http://localhost/facilities">', false);
    }

    public function test_seo_meta_tags_on_admission_page(): void
    {
        $response = $this->get('/admission');
        $response->assertStatus(200);

        // Core tags
        $response->assertSee('<meta name="description" content="Register your child at Graceheart Preschool. View admission criteria, fees structure, enrollment process, and submit inquiries online.">', false);
        $response->assertSee('<meta name="keywords" content="preschool admission, enrollment, age criteria, application form, school fees, join preschool">', false);
        $response->assertSee('<link rel="canonical" href="http://localhost/admission">', false);
    }

    public function test_seo_meta_tags_on_notices_page(): void
    {
        $response = $this->get('/notices');
        $response->assertStatus(200);

        // Core tags
        $response->assertSee('<meta name="description" content="Stay updated with the latest notices, circulars, exam schedules, and holiday announcements from Graceheart Preschool.">', false);
        $response->assertSee('<meta name="keywords" content="school notices, announcements, circulars, parents bulletin, school schedule, academic calendar">', false);
        $response->assertSee('<link rel="canonical" href="http://localhost/notices">', false);
    }

    public function test_seo_meta_tags_on_contact_page(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);

        // Core tags
        $response->assertSee('<meta name="description" content="Contact Graceheart Preschool. Get campus location, map directions, email address, phone numbers, and office timing hours.">', false);
        $response->assertSee('<meta name="keywords" content="contact school, campus location, google map, phone number, email address, school timings">', false);
    }

    public function test_admin_can_update_page_seo_metadata(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();

        // 1. Visit edit page, assert SEO fields are present
        $response = $this->actingAs($admin)
            ->get('/admin/pages/home/edit');
        $response->assertStatus(200);
        $response->assertSee('Metadata Settings');
        $response->assertSee('sections[seo][meta_description]');
        $response->assertSee('sections[seo][meta_keywords]');

        // 2. Submit new SEO parameters
        $response = $this->actingAs($admin)
            ->post('/admin/pages/home/update', [
                'sections' => [
                    'seo' => [
                        'meta_description' => 'Newly Updated Custom Home Meta Description for Preschool',
                        'meta_keywords' => 'custom keyword 1, custom keyword 2, custom preschool',
                    ]
                ]
            ]);

        $response->assertRedirect();

        // 3. Verify it is reflected on public homepage
        $publicResponse = $this->get('/');
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('<meta name="description" content="Newly Updated Custom Home Meta Description for Preschool">', false);
        $publicResponse->assertSee('<meta name="keywords" content="custom keyword 1, custom keyword 2, custom preschool">', false);
    }
}
