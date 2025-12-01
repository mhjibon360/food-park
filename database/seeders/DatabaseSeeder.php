<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\BlogSeeder;
use Database\Seeders\ChefSeeder;
use Database\Seeders\ReviewSeeder;
use Database\Seeders\BlogTagSeeder;
use Database\Seeders\BlogCategorySeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // UserSeeder::class,
            // ChefSeeder::class,
            // ProductSeeder::class,
            // BlogCategorySeeder::class,
            // BlogTagSeeder::class,
            // BlogSeeder::class,
            // ReviewSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
