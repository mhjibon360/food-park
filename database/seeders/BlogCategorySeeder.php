<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Burger'],
            ['name' => 'Chicken'],
            ['name' => 'Pizza'],
            ['name' => 'Desserts'],
            ['name' => 'Biryani'],
            ['name' => 'Grill'],
            ['name' => 'Fast Food'],
            ['name' => 'Snacks'],
            ['name' => 'Pasta & Noodles'],
            ['name' => 'Seafood'],
            ['name' => 'Sandwich'],
            ['name' => 'Drinks & Beverages'],
            ['name' => 'Street Food'],
            ['name' => 'Shawarma'],
            ['name' => 'Kebab'],
            ['name' => 'Fried Items'],
            ['name' => 'Deshi Food'],
            ['name' => 'Chinese'],
            ['name' => 'Thai'],
            ['name' => 'Indian Cuisine'],
            ['name' => 'Rice Dishes'],
            ['name' => 'Healthy Food'],
            ['name' => 'Salad & Soup'],
            ['name' => 'Breakfast'],
            ['name' => 'BBQ'],
            ['name' => 'Ice Cream'],
        ];

        foreach ($categories as $category) {
            DB::table('blog_categories')->insert([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'status' => 'active',
                'created_at' => Carbon::now(),
            ]);
        }
    }
}
