<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class AboutPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = [
            // =========================================================================
            // ABOUT PAGE
            // =========================================================================
            [
                'page_key' => 'about',
                'section_key' => 'hero',
                'content' => [
                    'title' => 'Our Story & Vision',
                    'subtitle' => 'Nurturing the future leaders, creators, and thinkers since 2018.',
                ],
            ],
            [
                'page_key' => 'about',
                'section_key' => 'mission_vision',
                'content' => [
                    'mission_title' => 'Our Mission',
                    'mission_text' => 'To provide a safe, happy, and stimulating environment where children can grow, learn, and play, building a strong foundation for lifelong learning.',
                    'vision_title' => 'Our Vision',
                    'vision_text' => 'To be a leading preschool that inspires curiosity, creativity, and compassion in every child, preparing them to thrive in a diverse and changing world.',
                ],
            ],
            [
                'page_key' => 'about',
                'section_key' => 'director',
                'content' => [
                    'title' => 'A Message From Our Director',
                    'name' => 'Mrs. Sarah Jenkins',
                    'text' => 'Welcome to Graceheart! As educators, we know that the early years are critical for brain development and social growth. Our goal is to make these years as joyful and enriching as possible. We partner with parents to ensure each child receives the care and guidance they need to blossom. We invite you to join our warm community and experience the joy of learning together.',
                    'image_path' => null,
                ],
            ],
            [
                'page_key' => 'about',
                'section_key' => 'team',
                'content' => [
                    'title' => 'Meet Our Caring Educators',
                    'items' => [
                        [
                            'name' => 'Ms. Emily Watson',
                            'role' => 'Lead Nursery Teacher',
                            'bio' => '5+ years experience in early education, passionate about storytelling and music.',
                            'color' => 'sky',
                            'image_path' => null,
                        ],
                        [
                            'name' => 'Ms. Clara Benson',
                            'role' => 'Kindergarten Specialist',
                            'bio' => 'Specializes in phonics and Montessori methods, loves outdoor learning.',
                            'color' => 'green',
                            'image_path' => null,
                        ],
                        [
                            'name' => 'Ms. Anita Roy',
                            'role' => 'Art & Craft Instructor',
                            'bio' => 'Encourages self-expression through colorful and creative hands-on projects.',
                            'color' => 'orange',
                            'image_path' => null,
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
