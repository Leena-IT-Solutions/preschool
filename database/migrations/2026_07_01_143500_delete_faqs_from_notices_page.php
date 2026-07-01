<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('page_contents')
            ->where('page_key', 'notices')
            ->where('section_key', 'faqs')
            ->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('page_contents')->insert([
            'page_key' => 'notices',
            'section_key' => 'faqs',
            'content' => json_encode([
                'title' => 'Frequently Asked Questions',
                'items' => [
                    [
                        'q' => 'What is the teacher-to-child ratio?',
                        'a' => 'We maintain a 1:10 ratio for Toddlers and 1:12 for Nursery and Kindergarten, ensuring personalized care.',
                    ],
                    [
                        'q' => 'Do you provide transport facilities?',
                        'a' => 'We have school vans with GPS tracking, speed governors, and female attendants.',
                    ],
                    [
                        'q' => 'How do you handle medical emergencies?',
                        'a' => 'We have a fully equipped first-aid room, trained staff, and a tie-up with a nearby pediatric clinic.',
                    ],
                ],
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
