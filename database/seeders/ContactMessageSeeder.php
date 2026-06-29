<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            [
                'name' => 'Sophia Martinez',
                'email' => 'sophia.m@example.com',
                'phone' => '+1 (555) 012-3456',
                'subject' => 'Inquiry about Summer Camp',
                'message' => 'Hello, I would like to know if you are conducting any summer camp programs for kids aged 3 to 5 this year? If yes, please share the details and schedule.',
                'status' => 'unread',
            ],
            [
                'name' => 'Michael Chang',
                'email' => 'mchang@example.com',
                'phone' => '+1 (555) 023-4567',
                'subject' => 'School Tour Scheduling',
                'message' => 'Hi Graceheart Team, I would love to visit the campus and see the classrooms. Are you open for tours on Saturday mornings, or is it only on weekdays?',
                'status' => 'read',
            ],
            [
                'name' => 'Jessica Taylor',
                'email' => 'jess.taylor@example.com',
                'phone' => '+1 (555) 034-5678',
                'subject' => 'Career Opportunities',
                'message' => 'Dear Hiring Manager, I am a certified early childhood educator with 4 years of experience. I wanted to inquire if there are any open positions for preschool teachers at your school.',
                'status' => 'unread',
            ],
            [
                'name' => 'David Wilson',
                'email' => 'david.wilson@example.com',
                'phone' => '+1 (555) 045-6789',
                'subject' => 'Fee Structure Query',
                'message' => 'Hello, could you please email me the detailed fee structure for the Lower Kindergarten (LKG) program for the upcoming academic year? Thank you.',
                'status' => 'unread',
            ],
            [
                'name' => 'Amanda Ross',
                'email' => 'amanda.ross@example.com',
                'phone' => '+1 (555) 056-7890',
                'subject' => 'Partnership Proposal',
                'message' => 'Greetings! We are a local children book publisher and would love to collaborate on a storytelling workshop event for your preschool kids. Let us know if you are interested.',
                'status' => 'read',
            ],
        ];

        foreach ($messages as $msg) {
            ContactMessage::create($msg);
        }
    }
}
