<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            "একদম অসাধারণ প্রোডাক্ট। Quality ঠিকঠাক পেয়েছি।",
            "Value for money. Highly recommended!",
            "ডেলিভারি অনেক ফাস্ট ছিল। প্রোডাক্ট ভালোই।",
            "Not bad but packaging could be better.",
            "Exactly as described. Happy with the purchase!",
            "দামে ভালো জিনিস। ব্যবহার করে মজা পাচ্ছি।",
            "Quality feels premium. Worth every taka!",
            "Average quality but okay for the price.",
            "Amazing product! Will buy again.",
            "এক কথায় অসাধারণ। অনেকদিন ধরে ব্যবহার করছি।",
            "Color, size সব ঠিকঠাক পেয়েছি।",
            "Didn't expect this good quality. Totally satisfied!",
            "Build quality ভালই। Recommend করব।",
            "Price অনুযায়ী ভালো। আরেকটু ভালো হলে perfect হত।",
            "Outstanding performance! Very happy.",
            "Fair quality. Delivery was also good.",
            "যারা কিনতে চান নিয়ে নিতে পারেন। আমি satisfied।",
            "Got what I expected. No complaints.",
            "The material feels solid and durable.",
            "Looks good and works perfectly.",
            "Honestly impressed with the product.",
            "ফিনিশিং আর লুক অনেক সুন্দর লেগেছে।",
        ];

        // Product IDs: 8–36 excluding 9
        $productIds = array_values(array_diff(range(8, 36), [9]));

        foreach ($productIds as $product_id) {
            for ($i = 1; $i <= 22; $i++) {
                DB::table('reviews')->insert([
                    'user_id'    => rand(1, 124),
                    'product_id' => $product_id,
                    'rating'     => rand(1, 5),
                    'message'    => $messages[array_rand($messages)],
                    'status'     => 'active',
                    'created_at' => now()->subDays(rand(1, 200)),
                ]);
            }
        }
    }
}
