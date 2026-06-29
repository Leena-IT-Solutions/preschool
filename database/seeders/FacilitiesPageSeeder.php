<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class FacilitiesPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = [
            // =========================================================================
            // FACILITIES PAGE
            // =========================================================================
            [
                'page_key' => 'facilities',
                'section_key' => 'hero',
                'content' => [
                    'title' => 'Our Playful Campus',
                    'subtitle' => 'A safe, clean, and vibrant space designed specifically for early learners.',
                ],
            ],
            [
                'page_key' => 'facilities',
                'section_key' => 'items',
                'content' => [
                    'title' => 'What Makes Our Campus Special',
                    'list' => [
                        [
                            'title' => 'Smart Classrooms',
                            'desc' => 'Bright, air-conditioned rooms equipped with interactive touch screens and child-sized furniture.',
                            'color' => 'sky',
                            'image_path' => 'images/smart_classroom.png',
                        ],
                        [
                            'title' => 'Safe Outdoor Playground',
                            'desc' => 'Soft-turf play area with slides, swings, and climbing frames, fully fenced and monitored.',
                            'color' => 'green',
                            'image_path' => 'images/playground.png',
                        ],
                        [
                            'title' => 'Sensory & Toy Room',
                            'desc' => 'A dedicated space for building blocks, puzzles, and sensory bins that stimulate brain development.',
                            'color' => 'orange',
                            'image_path' => 'images/sensory_room.png',
                        ],
                        [
                            'title' => 'Kids Library',
                            'desc' => 'A cozy reading corner stocked with colorful picture books, touch-and-feel books, and audio stories.',
                            'color' => 'yellow',
                            'image_path' => 'images/library.png',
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
