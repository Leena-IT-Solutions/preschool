<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class AdmissionPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = [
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
                        [
                            'step' => '1',
                            'title' => 'Submit Inquiry',
                            'desc' => 'Fill out our simple online inquiry form or visit our campus to get started.',
                        ],
                        [
                            'step' => '2',
                            'title' => 'School Tour & Interaction',
                            'desc' => 'Schedule a visit to see our classrooms, meet our educators, and discuss your child\'s needs.',
                        ],
                        [
                            'step' => '3',
                            'title' => 'Secure Admission',
                            'desc' => 'Submit the required documents and complete the registration to secure your child\'s seat.',
                        ],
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
                        [
                            'program' => 'Toddler Group',
                            'age' => '1.5 - 2.5 Years',
                        ],
                        [
                            'program' => 'Nursery',
                            'age' => '2.5 - 3.5 Years',
                        ],
                        [
                            'program' => 'Lower Kindergarten (LKG)',
                            'age' => '3.5 - 4.5 Years',
                        ],
                        [
                            'program' => 'Upper Kindergarten (UKG)',
                            'age' => '4.5 - 5.5 Years',
                        ],
                    ],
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
