<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class NoticesPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Copy dummy files to public storage to make resources downloadable immediately
        $dummyContent = "This is a sample Graceheart Preschool document.";
        
        Storage::disk('public')->put('documents/academic_calendar.pdf', $dummyContent);
        Storage::disk('public')->put('documents/parent_handbook.pdf', $dummyContent);
        Storage::disk('public')->put('documents/healthy_snack_guide.pdf', $dummyContent);

        $sections = [
            [
                'section_key' => 'hero',
                'content' => [
                    'title' => 'Notices',
                    'subtitle' => 'Everything you need to stay connected and support your child\'s learning journey.',
                ],
            ],

            [
                'section_key' => 'resources',
                'content' => [
                    'title' => 'Notices, Announcements & Circulars',
                    'links' => [
                        [
                            'title' => 'Academic Calendar 2026-27', 
                            'desc' => 'View holidays, term dates, and event schedules.',
                            'type' => 'Circular',
                            'date' => '2026-07-01',
                            'file_path' => 'documents/academic_calendar.pdf'
                        ],
                        [
                            'title' => 'Preschool Parent Handbook', 
                            'desc' => 'Read about our school policies, uniforms, and guidelines.',
                            'type' => 'Notice',
                            'date' => '2026-07-01',
                            'file_path' => 'documents/parent_handbook.pdf'
                        ],
                        [
                            'title' => 'Healthy Snack Guide', 
                            'desc' => 'Recommended nutritious snacks for your child\'s lunchbox.',
                            'type' => 'Announcement',
                            'date' => '2026-07-01',
                            'file_path' => 'documents/healthy_snack_guide.pdf'
                        ],
                    ],
                ],
            ],
        ];

        foreach ($sections as $section) {
            PageContent::updateOrCreate(
                [
                    'page_key' => 'notices',
                    'section_key' => $section['section_key'],
                ],
                [
                    'content' => $section['content'],
                ]
            );
        }
    }
}
