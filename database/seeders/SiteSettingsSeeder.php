<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'school_name' => 'Graceheart Preschool',
                'contact_email' => 'hello@graceheart.edu.in',
                'contact_phone' => '+91 98765 43210',
                'address' => '123, Sunshine Boulevard, Garden City, Bangalore - 560001',
                'facebook_url' => 'https://facebook.com/graceheartpreschool',
                'instagram_url' => 'https://instagram.com/graceheartpreschool',
                'logo_path' => null, // defaults to text logo or placeholder SVG
            ]
        );
    }
}
