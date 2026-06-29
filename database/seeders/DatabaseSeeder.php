<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSettingsSeeder::class,
            HomePageSeeder::class,
            AboutPageSeeder::class,
            LearningApproachPageSeeder::class,
            FacilitiesPageSeeder::class,
            AdmissionPageSeeder::class,
            ParentCornerPageSeeder::class,
            InquirySeeder::class,
            ContactMessageSeeder::class,
            PageContentsSeeder::class,
        ]);
    }
}
