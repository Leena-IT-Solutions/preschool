<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = [
            // =========================================================================
            // HOME PAGE
            // =========================================================================
            [
                'page_key' => 'home',
                'section_key' => 'hero',
                'content' => [
                    'title' => 'Where Learning Meets Play and Joy!',
                    'subtitle' => 'At Graceheart, we nurture young minds with love, care, and a play-based curriculum designed to spark creativity.',
                    'cta_text' => 'Apply for Admission',
                    'cta_link' => '/admission',
                    'enrollment_text' => 'Enrolling for Academic Year 2026-2027',
                ],
            ],
            [
                'page_key' => 'home',
                'section_key' => 'welcome',
                'content' => [
                    'title' => 'Welcome to Graceheart',
                    'subtitle' => 'A Second Home for Your Little One',
                    'text' => 'We believe that every child is unique and learns at their own pace. Our warm, nurturing environment and experienced teachers ensure your child feels safe, loved, and inspired to explore the world around them. We focus on building social skills, motor coordination, and a love for learning through hands-on play.',
                ],
            ],
            [
                'page_key' => 'home',
                'section_key' => 'values',
                'content' => [
                    'title' => 'Our Core Pillars',
                    'items' => [
                        [
                            'icon' => 'sparkles',
                            'title' => 'Creative Play',
                            'desc' => 'Encouraging imagination through art, music, storytelling, and free play.',
                            'color' => 'orange',
                        ],
                        [
                            'icon' => 'shield',
                            'title' => 'Safe & Secure',
                            'desc' => 'CCTV-monitored campus with child-safe infrastructure and trained staff.',
                            'color' => 'sky',
                        ],
                        [
                            'icon' => 'heart',
                            'title' => 'Nurturing Staff',
                            'desc' => 'Loving, certified educators dedicated to early childhood development.',
                            'color' => 'yellow',
                        ],
                        [
                            'icon' => 'book',
                            'title' => 'Active Learning',
                            'desc' => 'Montessori-inspired hands-on activities that make learning fun and organic.',
                            'color' => 'green',
                        ],
                    ],
                ],
            ],
            [
                'page_key' => 'home',
                'section_key' => 'programs',
                'content' => [
                    'title' => 'Our Programs',
                    'subtitle' => 'Tailored learning for every developmental stage',
                    'items' => [
                        [
                            'name' => 'Toddler Group',
                            'age' => '1.5 - 2.5 Years',
                            'time' => '9:00 AM - 11:30 AM',
                            'desc' => 'Sensory exploration, social interaction, basic motor skill development, and story sessions.',
                            'color' => 'sky',
                        ],
                        [
                            'name' => 'Nursery',
                            'age' => '2.5 - 3.5 Years',
                            'time' => '9:00 AM - 12:30 PM',
                            'desc' => 'Language development, creative arts, math readiness, and social play through fun activities.',
                            'color' => 'orange',
                        ],
                        [
                            'name' => 'Kindergarten',
                            'age' => '3.5 - 5.5 Years',
                            'time' => '9:00 AM - 1:30 PM',
                            'desc' => 'Structured learning, phonics, logical thinking, science discovery, and team-building play.',
                            'color' => 'green',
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
