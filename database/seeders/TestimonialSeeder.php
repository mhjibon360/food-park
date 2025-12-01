<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'image' => 'upload/testimonial/1.jpg',
                'name' => 'Rahim Uddin',
                'designation' => 'Entrepreneur',
                'details' => 'Rahim was impressed with the smooth service and fast delivery. He mentioned that the overall experience felt professional and reliable, making him confident to return again.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'upload/testimonial/2.jpg',
                'name' => 'Shamim Ahmed Chowdhury',
                'designation' => 'Marketing Specialist',
                'details' => 'Shamim appreciated how easily everything worked and how well the support team handled his questions. He said the platform feels modern and very user-friendly.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'upload/testimonial/3.jpg',
                'name' => 'Jubayer Hasan Mir',
                'designation' => 'Software Engineer',
                'details' => 'Jubayer shared that the system performs smoothly even under pressure. He liked the clean interface and said it saves him valuable time during daily tasks.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'upload/testimonial/4.jpg',
                'name' => 'Mahmudul Karim Shanto',
                'designation' => 'Business Analyst',
                'details' => 'Mahmudul praised the accuracy and efficiency of the service. He felt that the team clearly understands user needs and delivers a dependable experience.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'upload/testimonial/5.jpg',
                'name' => 'Fahim Bin Rahman',
                'designation' => 'E-Commerce Seller',
                'details' => 'Fahim noted how the platform boosted his productivity. He found the features intuitive and said it helps him focus on growing his online business.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'upload/testimonial/6.jpg',
                'name' => 'Nasima Akter Jui',
                'designation' => 'Content Creator',
                'details' => 'Nasima enjoyed the minimal design and ease of navigation. She said the experience feels refreshing and well-crafted for regular users like her.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'upload/testimonial/7.jpg',
                'name' => 'Tanzim Hossain Rafi',
                'designation' => 'Digital Strategist',
                'details' => 'Tanzim appreciated how organized the system is. He mentioned that the professional layout and stable performance make it reliable for long-term use.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'upload/testimonial/8.jpg',
                'name' => 'Sadia Noor Chowdhury',
                'designation' => 'HR Executive',
                'details' => 'Sadia said the experience felt smooth from start to finish. She found the support team responsive and the platform consistent in performance.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'upload/testimonial/9.jpg',
                'name' => 'Mehedi Hasan Jibon',
                'designation' => 'Full-Stack Developer',
                'details' => 'Mehedi described the service as efficient and thoughtfully designed. He appreciated how everything works without hassle and feels well optimized.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'upload/testimonial/10.jpg',
                'name' => 'Arifuzzaman Chowdhury',
                'designation' => 'Project Manager',
                'details' => 'Arifuzzaman admired the consistency and overall reliability of the platform. He noted that the workflow feels structured and supports team productivity.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('testimonials')->insert($testimonials);
    }
}
