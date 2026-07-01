<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\PageContent;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $seoData = [
            'home' => [
                'meta_description' => 'Nurturing young minds with a play-based curriculum. Explore our early learning programs, kindergarten, and childcare options.',
                'meta_keywords' => 'preschool, kindergarten, play school, early learning, child care, daycare, bangalore preschool',
            ],
            'about' => [
                'meta_description' => 'Learn about Graceheart Preschool\'s mission, values, history, and meet our team of dedicated early childhood educators.',
                'meta_keywords' => 'about graceheart, preschool philosophy, early educators, daycare teaching team, school values',
            ],
            'learning-approach' => [
                'meta_description' => 'Discover our playful and structured learning approach. Learn how we foster cognitive, emotional, and social development in early learners.',
                'meta_keywords' => 'early curriculum, play-based learning, cognitive development, sensory learning, kindergarten syllabus',
            ],
            'facilities' => [
                'meta_description' => 'Explore our child-friendly campus facilities, including modern classrooms, sensory gardens, play areas, and secure environments.',
                'meta_keywords' => 'school infrastructure, indoor playground, sensory garden, child safety, smart classrooms, preschool campus',
            ],
            'admission' => [
                'meta_description' => 'Register your child at Graceheart Preschool. View admission criteria, fees structure, enrollment process, and submit inquiries online.',
                'meta_keywords' => 'preschool admission, enrollment, age criteria, application form, school fees, join preschool',
            ],
            'notices' => [
                'meta_description' => 'Stay updated with the latest notices, circulars, exam schedules, and holiday announcements from Graceheart Preschool.',
                'meta_keywords' => 'school notices, announcements, circulars, parents bulletin, school schedule, academic calendar',
            ],
            'contact' => [
                'meta_description' => 'Contact Graceheart Preschool. Get campus location, map directions, email address, phone numbers, and office timing hours.',
                'meta_keywords' => 'contact school, campus location, google map, phone number, email address, school timings',
            ],
        ];

        foreach ($seoData as $pageKey => $content) {
            PageContent::updateOrCreate(
                [
                    'page_key' => $pageKey,
                    'section_key' => 'seo',
                ],
                [
                    'content' => $content,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        PageContent::where('section_key', 'seo')->delete();
    }
};
