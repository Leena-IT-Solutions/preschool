<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class LearningApproachPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = [
            // =========================================================================
            // LEARNING APPROACH PAGE
            // =========================================================================
            [
                'page_key' => 'learning-approach',
                'section_key' => 'hero',
                'content' => [
                    'title' => 'How We Teach',
                    'subtitle' => 'A child-centric, play-based approach that sparks a lifelong love for learning.',
                ],
            ],
            [
                'page_key' => 'learning-approach',
                'section_key' => 'methodology',
                'content' => [
                    'title' => 'Our Learning Philosophy',
                    'text' => 'We combine the best of Montessori and Play-Way methods. By offering a mix of structured activities and child-led exploration, we foster cognitive, social, emotional, and physical development. Children learn by doing, asking questions, and interacting with their peers.',
                ],
            ],
            [
                'page_key' => 'learning-approach',
                'section_key' => 'key_areas',
                'content' => [
                    'title' => 'Curriculum Areas',
                    'subtitle' => 'Hands-on learning across key domains of early childhood',
                    'items' => [
                        [
                            'title' => 'Language & Phonics',
                            'desc' => 'Storytelling, letter recognition, and phonics games to build early reading and communication skills.',
                            'icon' => 'book-open',
                            'color' => 'sky',
                        ],
                        [
                            'title' => 'Numeracy & Logic',
                            'desc' => 'Counting, sorting, pattern-making, and shapes using tactile learning aids.',
                            'icon' => 'binary',
                            'color' => 'orange',
                        ],
                        [
                            'title' => 'Creative Arts',
                            'desc' => 'Painting, clay modeling, music, and dramatic play to unleash imagination.',
                            'icon' => 'palette',
                            'color' => 'yellow',
                        ],
                        [
                            'title' => 'Science & Sensory',
                            'desc' => 'Exploring nature, simple cooking, water play, and sensory bins.',
                            'icon' => 'flask',
                            'color' => 'green',
                        ],
                    ],
                ],
            ],
            [
                'page_key' => 'learning-approach',
                'section_key' => 'development_pillars',
                'content' => [
                    'title' => 'Pillars of Development',
                    'subtitle' => 'Fostering holistic growth in every child',
                    'items' => [
                        [
                            'title' => 'Cognitive Skills',
                            'desc' => 'Problem solving, memory games, and logical reasoning activities.',
                            'icon' => 'brain',
                            'color' => 'orange',
                        ],
                        [
                            'title' => 'Social & Emotional',
                            'desc' => 'Sharing, expressing feelings, empathy, and team cooperation.',
                            'icon' => 'smile',
                            'color' => 'sky',
                        ],
                        [
                            'title' => 'Physical & Motor',
                            'desc' => 'Gross motor play (climbing, jumping) and fine motor tasks (beading, writing).',
                            'icon' => 'activity',
                            'color' => 'green',
                        ],
                    ],
                ],
            ],
            [
                'page_key' => 'learning-approach',
                'section_key' => 'schedule',
                'content' => [
                    'title' => 'A Typical Day at Graceheart',
                    'subtitle' => 'A balanced routine of learning, play, and rest',
                    'items' => [
                        ['time' => '09:00 AM', 'activity' => 'Welcome & Circle Time', 'details' => 'Greeting friends, calendar talk, and action songs.'],
                        ['time' => '09:30 AM', 'activity' => 'Interactive Learning Session', 'details' => 'Phonics, numbers, or science themes using sensory kits.'],
                        ['time' => '10:30 AM', 'activity' => 'Healthy Snack Break', 'details' => 'Eating together and learning table manners.'],
                        ['time' => '11:00 AM', 'activity' => 'Outdoor & Free Play', 'details' => 'Sandbox, slides, and group games in our safe playground.'],
                        ['time' => '12:00 PM', 'activity' => 'Creative Expression', 'details' => 'Art, music, movement, or storytelling.'],
                        ['time' => '12:30 PM', 'activity' => 'Goodbyes & Departure', 'details' => 'Packing up and reflection on the day\'s fun.'],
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
