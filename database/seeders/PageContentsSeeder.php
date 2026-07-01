<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = [
            // Note: Home page contents are seeded via HomePageSeeder.php

            // Note: About page contents are seeded via AboutPageSeeder.php

            // Note: Learning Approach page contents are seeded via LearningApproachPageSeeder.php

            // Note: Facilities page contents are seeded via FacilitiesPageSeeder.php


            // =========================================================================
            // ADMISSION PAGE
            // =========================================================================
            [
                'page_key' => 'admission',
                'section_key' => 'hero',
                'content' => [
                    'title' => 'Join the Graceheart Family',
                    'subtitle' => 'Simple steps to secure a bright, joyful future for your child.',
                ],
            ],
            [
                'page_key' => 'admission',
                'section_key' => 'process',
                'content' => [
                    'title' => 'Our Admission Process',
                    'steps' => [
                        ['step' => '1', 'title' => 'Submit Inquiry', 'desc' => 'Fill out the online inquiry form below with your details.'],
                        ['step' => '2', 'title' => 'School Visit', 'desc' => 'Schedule a tour of our campus and meet our teachers.'],
                        ['step' => '3', 'title' => 'Registration', 'desc' => 'Submit required documents and secure your child\'s seat.'],
                    ],
                ],
            ],
            [
                'page_key' => 'admission',
                'section_key' => 'criteria',
                'content' => [
                    'title' => 'Age Criteria',
                    'subtitle' => 'Calculated as of June 1st of the academic year',
                    'items' => [
                        ['program' => 'Toddler Group', 'age' => '1.5 - 2.5 Years'],
                        ['program' => 'Nursery', 'age' => '2.5 - 3.5 Years'],
                        ['program' => 'Lower Kindergarten (LKG)', 'age' => '3.5 - 4.5 Years'],
                        ['program' => 'Upper Kindergarten (UKG)', 'age' => '4.5 - 5.5 Years'],
                    ],
                ],
            ],

            // =========================================================================
            // CONTACT PAGE
            // =========================================================================
            [
                'page_key' => 'contact',
                'section_key' => 'hero',
                'content' => [
                    'title' => 'Get in Touch',
                    'subtitle' => 'We would love to welcome you and your child to our campus. Reach out to us today!',
                ],
            ],

            // =========================================================================
            // SEO METADATA FOR ALL PAGES
            // =========================================================================
            [
                'page_key' => 'home',
                'section_key' => 'seo',
                'content' => [
                    'meta_description' => 'Nurturing young minds with a play-based curriculum. Explore our early learning programs, kindergarten, and childcare options.',
                    'meta_keywords' => 'preschool, kindergarten, play school, early learning, child care, daycare, bangalore preschool',
                ],
            ],
            [
                'page_key' => 'about',
                'section_key' => 'seo',
                'content' => [
                    'meta_description' => 'Learn about Graceheart Preschool\'s mission, values, history, and meet our team of dedicated early childhood educators.',
                    'meta_keywords' => 'about graceheart, preschool philosophy, early educators, daycare teaching team, school values',
                ],
            ],
            [
                'page_key' => 'learning-approach',
                'section_key' => 'seo',
                'content' => [
                    'meta_description' => 'Discover our playful and structured learning approach. Learn how we foster cognitive, emotional, and social development in early learners.',
                    'meta_keywords' => 'early curriculum, play-based learning, cognitive development, sensory learning, kindergarten syllabus',
                ],
            ],
            [
                'page_key' => 'facilities',
                'section_key' => 'seo',
                'content' => [
                    'meta_description' => 'Explore our child-friendly campus facilities, including modern classrooms, sensory gardens, play areas, and secure environments.',
                    'meta_keywords' => 'school infrastructure, indoor playground, sensory garden, child safety, smart classrooms, preschool campus',
                ],
            ],
            [
                'page_key' => 'admission',
                'section_key' => 'seo',
                'content' => [
                    'meta_description' => 'Register your child at Graceheart Preschool. View admission criteria, fees structure, enrollment process, and submit inquiries online.',
                    'meta_keywords' => 'preschool admission, enrollment, age criteria, application form, school fees, join preschool',
                ],
            ],
            [
                'page_key' => 'notices',
                'section_key' => 'seo',
                'content' => [
                    'meta_description' => 'Stay updated with the latest notices, circulars, exam schedules, and holiday announcements from Graceheart Preschool.',
                    'meta_keywords' => 'school notices, announcements, circulars, parents bulletin, school schedule, academic calendar',
                ],
            ],
            [
                'page_key' => 'contact',
                'section_key' => 'seo',
                'content' => [
                    'meta_description' => 'Contact Graceheart Preschool. Get campus location, map directions, email address, phone numbers, and office timing hours.',
                    'meta_keywords' => 'contact school, campus location, google map, phone number, email address, school timings',
                ],
            ],
        ];

        foreach ($contents as $item) {
            PageContent::updateOrCreate(
                [
                    'page_key' => $item['page_key'],
                    'section_key' => $item['section_key'],
                ],
                [
                    'content' => $item['content'],
                ]
            );
        }
    }
}
