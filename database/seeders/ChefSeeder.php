<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ChefSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chefs')->insert([
            [
                'name' => 'Rahim Uddin',
                'image' => 'upload/chef/1.jpg',
                'designation' => 'Head Chef',
                'facebook' => 'https://facebook.com/rahim.uddin',
                'instagram' => 'https://instagram.com/rahim_chef',
                'twitter' => 'https://twitter.com/rahimuddin',
                'behance' => 'https://behance.net/rahimuddin',
                'status' => 'active',
            ],
            [
                'name' => 'Sajjad Karim',
                'image' => 'upload/chef/2.jpg',
                'designation' => 'Sous Chef',
                'facebook' => 'https://facebook.com/sajjad.karim',
                'instagram' => 'https://instagram.com/sajjad_cooks',
                'twitter' => 'https://twitter.com/sajjadkarim',
                'behance' => 'https://behance.net/sajjadkarim',
                'status' => 'active',
            ],
            [
                'name' => 'Tanvir Hasan',
                'image' => 'upload/chef/3.jpg',
                'designation' => 'Grill Chef',
                'facebook' => 'https://facebook.com/tanvir.hasan',
                'instagram' => 'https://instagram.com/tanvir_grill',
                'twitter' => 'https://twitter.com/tanvirhasan',
                'behance' => 'https://behance.net/tanvirhasan',
                'status' => 'deacative',
            ],
            [
                'name' => 'Nafisa Akter',
                'image' => 'upload/chef/4.jpg',
                'designation' => 'Pastry Chef',
                'facebook' => 'https://facebook.com/nafisa.akter',
                'instagram' => 'https://instagram.com/nafisa_pasty',
                'twitter' => 'https://twitter.com/nafisaakter',
                'behance' => 'https://behance.net/nafisaakter',
                'status' => 'active',
            ],
            [
                'name' => 'Rashida Khatun',
                'image' => 'upload/chef/5.jpg',
                'designation' => 'Dessert Artist',
                'facebook' => 'https://facebook.com/rashida.khatun',
                'instagram' => 'https://instagram.com/rashida_sweets',
                'twitter' => 'https://twitter.com/rashidakhatun',
                'behance' => 'https://behance.net/rashidakhatun',
                'status' => 'deacative',
            ],
            [
                'name' => 'Farzana Chowdhury',
                'image' => 'upload/chef/6.jpg',
                'designation' => 'Baking Instructor',
                'facebook' => 'https://facebook.com/farzana.chowdhury',
                'instagram' => 'https://instagram.com/farzana_bakes',
                'twitter' => 'https://twitter.com/farzanabake',
                'behance' => 'https://behance.net/farzanachowdhury',
                'status' => 'active',
            ],
            [
                'name' => 'Imran Hossain',
                'image' => 'upload/chef/7.jpg',
                'designation' => 'BBQ Specialist',
                'facebook' => 'https://facebook.com/imran.hossain',
                'instagram' => 'https://instagram.com/imran_bbq',
                'twitter' => 'https://twitter.com/imranbbq',
                'behance' => 'https://behance.net/imranhossain',
                'status' => 'deacative',
            ],
            [
                'name' => 'Sadia Rahman',
                'image' => 'upload/chef/8.jpg',
                'designation' => 'Culinary Artist',
                'facebook' => 'https://facebook.com/sadia.rahman',
                'instagram' => 'https://instagram.com/sadia_cooks',
                'twitter' => 'https://twitter.com/sadiarahman',
                'behance' => 'https://behance.net/sadiarahman',
                'status' => 'active',
            ],
            [
                'name' => 'Fahim Ahmed',
                'image' => 'upload/chef/9.jpg',
                'designation' => 'Food Stylist',
                'facebook' => 'https://facebook.com/fahim.ahmed',
                'instagram' => 'https://instagram.com/fahim_food',
                'twitter' => 'https://twitter.com/fahimahmed',
                'behance' => 'https://behance.net/fahimahmed',
                'status' => 'deacative',
            ],
            [
                'name' => 'Mousumi Sultana',
                'image' => 'upload/chef/10.jpg',
                'designation' => 'Nutrition Chef',
                'facebook' => 'https://facebook.com/mousumi.sultana',
                'instagram' => 'https://instagram.com/mousumi_nutri',
                'twitter' => 'https://twitter.com/mousumisultana',
                'behance' => 'https://behance.net/mousumisultana',
                'status' => 'active',
            ],
        ]);
    }
}
