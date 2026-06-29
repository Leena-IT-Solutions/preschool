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
