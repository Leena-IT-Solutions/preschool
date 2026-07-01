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
                'google_map_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.9734199923835!2d77.59247731536484!3d12.971598718361099!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae1670c0c7b01d%3A0x63db61a7a03fb40e!2sBengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1624869500000!5m2!1sen!2sin',
                'office_hours' => "Mon - Fri: 8:30 AM - 3:30 PM\nSaturday: 9:00 AM - 1:00 PM",
            ]
        );
    }
}
