<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        // mapping of category ids (as you provided) to example titles (realistic & category-dependent)
        $categoryTitles = [
            10 => ['Quick Crispy Burger', 'Loaded Cheese Burger', 'Spicy BBQ Beef Burger'],
            11 => ['Evening Snack Platter', 'Crispy Veg Bites', 'Street Style Nuggets'],
            12 => ['Creamy Alfredo Pasta', 'Spicy Schezwan Noodles', 'Classic Macaroni Bake'],
            13 => ['Grilled Prawn Feast', 'Hilsha Special Curry', 'Crispy Fish & Chips'],
            14 => ['Club Sandwich Classic', 'Grilled Chicken Sandwich', 'Veggie Deluxe Sandwich'],
            15 => ['Mango Lassi & Juice Combos', 'Signature Milkshakes', 'Cold Coffee Creations'],
            16 => ['Fuchka Night Guide', 'Top Street Snacks To Try', 'Budget Street Food Tour'],
            17 => ['Chicken Shawarma Wrap', 'Beef Shawarma Plate', 'Home-style Shawarma'],
            18 => ['Reshmi Kebab Platter', 'Charcoal Seekh Special', 'Malai Tikka Recipe'],
            19 => ['Crispy Fried Chicken Guide', 'Perfect Onion Rings', 'Fried Fish Bowl'],
            20 => ['Deshi Bhuna Gosht', 'Country Style Mixed Rice', 'Homestyle Lentil & Rice'],
            21 => ['Hot & Sour Chinese', 'Schezwan Chicken', 'Veg Manchurian Bowl'],
            22 => ['Thai Green Curry', 'Pad Thai Noodles', 'Thai Basil Chicken'],
            23 => ['Butter Chicken Special', 'Paneer Tikka Masala', 'Biryani Side Curries'],
            24 => ['Special Rice Bowl', 'Lemon Garlic Rice', 'Kolkata-style Pulao'],
            25 => ['High Protein Bowls', 'Low-fat Meal Plans', 'Healthy Wraps & Salads'],
            26 => ['Classic Caesar Salad', 'Tom Yum Soup', 'Refreshing Gazpacho'],
            27 => ['Breakfast Paratha Combo', 'Pancakes with Honey', 'Hearty Omelette Breakfast'],
            28 => ['BBQ Night at Home', 'Smoky Grill Tips', 'Mixed Grill Platter'],
            29 => ['Premium Ice Cream Sundae', 'Mango Kulfi Delight', 'Chocolate Overload Cake']
        ];

        // base paragraph used to build ~1000 word details (will be repeated)
        $baseParagraph = "This recipe and guide explores the flavours, techniques, and traditions behind the dish. "
            . "We start with selecting the best ingredients: fresh produce, high-quality proteins, and balanced spices. "
            . "Step-by-step, you'll learn how to prepare marinades, build layers of taste, and use cooking methods that maximise texture and aroma. "
            . "Tips include how to control heat, achieve the desired crust or tenderness, and pair the meal with suitable sides and beverages. "
            . "We also discuss presentation ideas so the dish can shine on the table and be a hit for family dinners or small gatherings. "
            . "The health-conscious notes cover lighter alternatives and portion control recommendations. "
            . "Finally, this guide includes troubleshooting — common mistakes and how to fix them — plus a short FAQ to clarify doubts.";

        // function to approximate 1000 words by repeating the base paragraph and trimming
        $makeLongDetails = function($title) use ($baseParagraph) {
            // start with a title paragraph
            $intro = "Recipe & Story: {$title}\n\n";
            $repeated = $intro . str_repeat($baseParagraph . " ", 25); // 25 repeats -> ~1000+ words
            // ensure it's not absurdly long for DB; trim trailing spaces
            return trim($repeated);
        };

        $now = Carbon::now();

        $posts = [];
        $postId = 1;
        $thumbIndex = 1;

        // We'll create 40 posts; cycle through the provided category IDs (10..29)
        $categoryIds = range(10, 29);
        $totalPosts = 40;

        for ($i = 0; $i < $totalPosts; $i++) {
            // choose category in round-robin
            $catId = $categoryIds[$i % count($categoryIds)];

            // pick a title from mapping (rotate if multiple)
            $titlesForCat = $categoryTitles[$catId] ?? ["Delicious Recipe {$postId}"];
            $title = $titlesForCat[$i % count($titlesForCat)] . " — Recipe & Tips";

            $slug = Str::slug($title) . '-' . $postId;

            $details = $makeLongDetails($title);

            // status: randomly pick active or deacative (as you specified 'deacative' spelling)
            $status = (rand(0, 1) ? 'active' : 'deacative');

            $createdAt = $now->copy()->subDays(rand(0, 90))->format('Y-m-d H:i:s');
            $updatedAt = (rand(0, 1) ? $createdAt : $now->copy()->subDays(rand(0, 30))->format('Y-m-d H:i:s'));

            $posts[] = [
                'id' => $postId,
                'user_id' => 1,
                'category_id' => $catId,
                'title' => $title,
                'slug' => $slug,
                'details' => $details,
                'thumbnail' => "upload/blog/thumbnail/{$thumbIndex}.jpg",
                'status' => $status,
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ];

            $postId++;
            $thumbIndex++;
            // reset thumbnail if exceed some number (assuming you have images 1..40)
            if ($thumbIndex > 40) {
                $thumbIndex = 1;
            }
        }

        // Insert into blog_posts
        DB::table('blog_posts')->insert($posts);

        // Now attach tags in blog_posts_tags pivot table
        // For each inserted post, attach 2-4 random tag ids between 3 and 193 (as you indicated)
        $pivotInserts = [];
        $tagMin = 3;
        $tagMax = 193;

        foreach ($posts as $p) {
            $numTags = rand(2, 4);
            $used = [];
            for ($t = 0; $t < $numTags; $t++) {
                do {
                    $tagId = rand($tagMin, $tagMax);
                } while (in_array($tagId, $used));
                $used[] = $tagId;

                $pivotInserts[] = [
                    'blog_posts_id' => $p['id'],
                    'blog_tag_id' => $tagId,
                ];
            }
        }

        // Insert pivot data
        DB::table('blog_posts_tags')->insert($pivotInserts);
    }
}
