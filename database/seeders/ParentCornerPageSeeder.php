<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ParentCornerPageSeeder extends Seeder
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
                    'title' => 'Parent Resource Corner',
                    'subtitle' => 'Everything you need to stay connected and support your child\'s learning journey.',
                ],
            ],
            [
                'section_key' => 'faqs',
                'content' => [
                    'title' => 'Frequently Asked Questions',
                    'items' => [
                        [
                            'q' => 'What is the teacher-to-child ratio?',
                            'a' => 'We maintain a 1:10 ratio for Toddlers and 1:12 for Nursery and Kindergarten, ensuring personalized care.',
                        ],
                        [
                            'q' => 'Do you provide transport facilities?',
                            'a' => 'Yes, we have school vans with GPS tracking, speed governors, and female attendants.',
                        ],
                        [
                            'q' => 'How do you handle medical emergencies?',
                            'a' => 'We have a fully equipped first-aid room, trained staff, and a tie-up with a nearby pediatric clinic.',
                        ],
                    ],
                ],
            ],
            [
                'section_key' => 'resources',
                'content' => [
                    'title' => 'Quick Resources',
                    'links' => [
                        [
                            'title' => 'Academic Calendar 2026-27', 
                            'desc' => 'View holidays, term dates, and event schedules.',
                            'file_path' => 'documents/academic_calendar.pdf'
                        ],
                        [
                            'title' => 'Preschool Parent Handbook', 
                            'desc' => 'Read about our school policies, uniforms, and guidelines.',
                            'file_path' => 'documents/parent_handbook.pdf'
                        ],
                        [
                            'title' => 'Healthy Snack Guide', 
                            'desc' => 'Recommended nutritious snacks for your child\'s lunchbox.',
                            'file_path' => 'documents/healthy_snack_guide.pdf'
                        ],
                    ],
                ],
            ],
        ];

        foreach ($sections as $section) {
            PageContent::updateOrCreate(
                [
                    'page_key' => 'parent-corner',
                    'section_key' => $section['section_key'],
                ],
                [
                    'content' => $section['content'],
                ]
            );
        }
    }
}
