<?php

namespace Database\Seeders;

use App\Models\Inquiry;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $inquiries = [
            [
                'child_name' => 'Liam Smith',
                'child_dob' => '2023-04-12',
                'parent_name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'phone' => '+1 (555) 019-2834',
                'program_interested' => 'Toddler Group',
                'academic_year' => '2026-2027',
                'message' => 'We would love to schedule a tour next Tuesday if possible. Liam is very excited!',
            ],
            [
                'child_name' => 'Emma Johnson',
                'child_dob' => '2022-08-25',
                'parent_name' => 'Sarah Johnson',
                'email' => 'sarah.j@example.com',
                'phone' => '+1 (555) 023-4567',
                'program_interested' => 'Nursery',
                'academic_year' => '2026-2027',
                'message' => 'Does the nursery program include lunch/snacks, or do we need to send them from home?',
            ],
            [
                'child_name' => 'Noah Williams',
                'child_dob' => '2021-11-05',
                'parent_name' => 'David Williams',
                'email' => 'david.w@example.com',
                'phone' => '+1 (555) 034-5678',
                'program_interested' => 'Lower Kindergarten (LKG)',
                'academic_year' => '2027-2028',
                'message' => 'Noah has been to a playgroup before. We are looking for a structured LKG curriculum.',
            ],
            [
                'child_name' => 'Olivia Brown',
                'child_dob' => '2020-05-18',
                'parent_name' => 'Emily Brown',
                'email' => 'emily.brown@example.com',
                'phone' => '+1 (555) 045-6789',
                'program_interested' => 'Upper Kindergarten (UKG)',
                'academic_year' => '2027-2028',
                'message' => 'Looking to enroll Olivia for UKG. We recently moved to the neighborhood.',
            ],
        ];

        foreach ($inquiries as $inquiry) {
            Inquiry::create($inquiry);
        }
    }
}
