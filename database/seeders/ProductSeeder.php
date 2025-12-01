<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 1,
                'title' => 'Classic Beef Burger with Cheese',
                'slug' => 'classic-beef-burger-with-cheese',
                'thumbnail' => 'upload/product/thumbnail/1.jpg',
                'price' => 320,
                'offer_price' => 280,
                'short_details' => 'Juicy beef patty layered with cheddar cheese and lettuce.
Perfectly grilled and served with crispy fries.
Ideal for lunch or a quick snack.
A customer favorite across Bangladesh.',
                'quantity' => 25,
                'long_details' => '<p>Our beef burger is made from 100% pure beef, grilled with butter and garlic for a smoky aroma. It’s topped with melted cheddar, lettuce, tomato, and our special house sauce inside a toasted sesame bun.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 1,
                'title' => 'Crispy Chicken Burger Deluxe',
                'slug' => 'crispy-chicken-burger-deluxe',
                'thumbnail' => 'upload/product/thumbnail/2.jpg',
                'price' => 280,
                'offer_price' => 250,
                'short_details' => 'Crispy fried chicken fillet with creamy mayo.
Served with soft bun and fries.
Golden coating ensures extra crunch.
Perfect comfort food.',
                'quantity' => 20,
                'long_details' => '<p>The chicken fillet is marinated overnight, coated in seasoned breadcrumbs, and deep-fried until golden. Topped with lettuce, mayo, and cheese. Served hot with fries and coleslaw.</p>',
                'daily_offer' => 'deactive',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 1,
                'title' => 'BBQ Chicken Burger',
                'slug' => 'bbq-chicken-burger',
                'thumbnail' => 'upload/product/thumbnail/3.jpg',
                'price' => 300,
                'offer_price' => 270,
                'short_details' => 'Smoky BBQ grilled chicken breast burger.
Soft bun with cheese and BBQ sauce.
Served with fries.
A premium burger experience.',
                'quantity' => 15,
                'long_details' => '<p>This burger features marinated chicken grilled with BBQ sauce and topped with caramelized onions, lettuce, and melted cheese. Perfect for BBQ lovers craving smoky flavors.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 2,
                'title' => 'Spicy Chicken Masala Curry',
                'slug' => 'spicy-chicken-masala-curry',
                'thumbnail' => 'upload/product/thumbnail/4.jpg',
                'price' => 280,
                'offer_price' => 240,
                'short_details' => 'Tender chicken cooked in traditional Bangladeshi masala.
Rich aroma and perfect spice.
Served with naan or rice.
A must-try dish.',
                'quantity' => 30,
                'long_details' => '<p>Fresh chicken simmered with onions, tomatoes, yogurt, and a blend of masala spices for a flavorful curry. A top seller among Bangladeshi customers who love authentic taste.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 2,
                'title' => 'Butter Chicken Special',
                'slug' => 'butter-chicken-special',
                'thumbnail' => 'upload/product/thumbnail/5.jpg',
                'price' => 340,
                'offer_price' => 299,
                'short_details' => 'Creamy butter chicken in tomato gravy.
Mild spice and rich taste.
Served with naan or paratha.
Popular choice for families.',
                'quantity' => 20,
                'long_details' => '<p>Boneless chicken cooked with butter, cream, and tomato puree. Perfect balance of spice and sweetness, garnished with fresh coriander. Best paired with garlic naan.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 2,
                'title' => 'Garlic Chicken Bhuna',
                'slug' => 'garlic-chicken-bhuna',
                'thumbnail' => 'upload/product/thumbnail/6.jpg',
                'price' => 260,
                'offer_price' => 230,
                'short_details' => 'Rich bhuna chicken cooked with garlic and onions.
Perfectly thick gravy.
Goes well with rice.
Authentic home-style recipe.',
                'quantity' => 18,
                'long_details' => '<p>Marinated chicken stir-fried in hot oil with garlic paste and onions until the gravy becomes thick. Medium spicy with a bold garlic aroma.</p>',
                'daily_offer' => 'deactive',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 3,
                'title' => 'Cheesy Chicken Pizza',
                'slug' => 'cheesy-chicken-pizza',
                'thumbnail' => 'upload/product/thumbnail/7.jpg',
                'price' => 520,
                'offer_price' => 480,
                'short_details' => 'Loaded with mozzarella and shredded chicken.
Crispy crust baked in stone oven.
Perfect for sharing.
Weekend favorite.',
                'quantity' => 20,
                'long_details' => '<p>A hand-tossed base with house sauce, mozzarella, and grilled chicken. Baked till golden for that perfect cheese pull every time.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 3,
                'title' => 'Beef Pepperoni Pizza',
                'slug' => 'beef-pepperoni-pizza',
                'thumbnail' => 'upload/product/thumbnail/8.jpg',
                'price' => 560,
                'offer_price' => 510,
                'short_details' => 'Thin crust pizza topped with spicy beef pepperoni.
Melty cheese and herbs.
Served with garlic dip.
Bangladeshi favorite flavor.',
                'quantity' => 15,
                'long_details' => '<p>A perfect fusion of crispy crust and rich beef pepperoni slices. Each bite offers a bold smoky taste balanced with soft cheese.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 3,
                'title' => 'Veg Supreme Pizza',
                'slug' => 'veg-supreme-pizza',
                'thumbnail' => 'upload/product/thumbnail/9.jpg',
                'price' => 480,
                'offer_price' => 440,
                'short_details' => 'Loaded with bell peppers, onions, and olives.
Cheesy vegetarian delight.
Perfect for veggie lovers.
Oven baked fresh.',
                'quantity' => 20,
                'long_details' => '<p>Our Veg Supreme combines capsicum, olives, onions, and tomatoes with mozzarella and herbed sauce. Light yet flavorful pizza choice.</p>',
                'daily_offer' => 'deactive',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 4,
                'title' => 'Chocolate Lava Cake',
                'slug' => 'chocolate-lava-cake',
                'thumbnail' => 'upload/product/thumbnail/10.jpg',
                'price' => 220,
                'offer_price' => 180,
                'short_details' => 'Warm chocolate cake with molten center.
Served with ice cream.
Perfect dessert ending.
Freshly baked daily.',
                'quantity' => 40,
                'long_details' => '<p>Soft sponge with gooey chocolate center baked to perfection. A premium dessert served with vanilla scoop and syrup drizzle.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 4,
                'title' => 'Caramel Custard Pudding',
                'slug' => 'caramel-custard-pudding',
                'thumbnail' => 'upload/product/thumbnail/11.jpg',
                'price' => 160,
                'offer_price' => 130,
                'short_details' => 'Soft caramel custard dessert loved by everyone.
Made with milk, eggs, and sugar.
Smooth texture and rich flavor.
Served chilled after meal.',
                'quantity' => 25,
                'long_details' => '<p>Classic Bangladeshi-style caramel pudding with silky texture and perfect sweetness. Made from fresh milk, eggs, sugar, and vanilla. Served chilled with a layer of golden caramel.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 4,
                'title' => 'Red Velvet Cake Slice',
                'slug' => 'red-velvet-cake-slice',
                'thumbnail' => 'upload/product/thumbnail/12.jpg',
                'price' => 220,
                'offer_price' => 190,
                'short_details' => 'Soft red velvet sponge with cream cheese frosting.
Perfect sweetness level.
A premium dessert item.
Freshly made daily.',
                'quantity' => 30,
                'long_details' => '<p>Moist red velvet layers topped with smooth cream cheese frosting. Made with high-quality cocoa and butter, ideal for birthdays or special treats.</p>',
                'daily_offer' => 'deactive',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 9,
                'title' => 'Kacchi Biryani Dhaka Style',
                'slug' => 'kacchi-biryani-dhaka-style',
                'thumbnail' => 'upload/product/thumbnail/13.jpg',
                'price' => 420,
                'offer_price' => 380,
                'short_details' => 'Traditional Dhaka-style kacchi biryani with mutton.
Cooked with saffron and ghee.
Rich aroma, royal taste.
Served with salad and borhani.',
                'quantity' => 40,
                'long_details' => '<p>Long-grain basmati rice layered with marinated mutton, potatoes, and fried onions. Cooked on dum for hours to achieve authentic kacchi flavor. A true celebration dish of Bangladesh.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 9,
                'title' => 'Beef Tehari Old Dhaka Style',
                'slug' => 'beef-tehari-old-dhaka-style',
                'thumbnail' => 'upload/product/thumbnail/14.jpg',
                'price' => 300,
                'offer_price' => 260,
                'short_details' => 'Famous Old Dhaka-style beef tehari.
Spiced rice and tender beef chunks.
Authentic aroma and taste.
Served with salad.',
                'quantity' => 35,
                'long_details' => '<p>Beef Tehari is a classic Bangladeshi rice dish with bold spices, aromatic basmati rice, and soft beef pieces cooked together. A must-try for spice lovers.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 9,
                'title' => 'Hyderabadi Chicken Biryani',
                'slug' => 'hyderabadi-chicken-biryani',
                'thumbnail' => 'upload/product/thumbnail/15.jpg',
                'price' => 350,
                'offer_price' => 310,
                'short_details' => 'Authentic Hyderabadi biryani with tender chicken.
Cooked with saffron and yogurt.
Rich and flavorful.
Perfect for lunch or dinner.',
                'quantity' => 30,
                'long_details' => '<p>Prepared using marinated chicken, basmati rice, and biryani masala, this dish brings the royal Hyderabadi flavor. Each grain of rice is fragrant and soaked in spice.</p>',
                'daily_offer' => 'deactive',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 10,
                'title' => 'Smoky Chicken Grill Platter',
                'slug' => 'smoky-chicken-grill-platter',
                'thumbnail' => 'upload/product/thumbnail/16.jpg',
                'price' => 420,
                'offer_price' => 380,
                'short_details' => 'Charcoal-grilled chicken breast with smoky flavor.
Served with mashed potatoes.
High-protein and delicious.
Perfect for dinner.',
                'quantity' => 25,
                'long_details' => '<p>Grilled chicken marinated in special herbs and spices, cooked over live charcoal for smoky aroma. Served with sautéed vegetables and mashed potatoes.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 10,
                'title' => 'BBQ Beef Grill Combo',
                'slug' => 'bbq-beef-grill-combo',
                'thumbnail' => 'upload/product/thumbnail/17.jpg',
                'price' => 480,
                'offer_price' => 440,
                'short_details' => 'Tender BBQ beef steak with smoky sauce.
Served with fries and vegetables.
Rich flavor and juicy texture.
Best seller in grill menu.',
                'quantity' => 18,
                'long_details' => '<p>Boneless beef steak grilled with BBQ glaze and served hot with fries and salad. A filling, flavorful combo meal for meat lovers.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 10,
                'title' => 'Peri Peri Chicken Grill',
                'slug' => 'peri-peri-chicken-grill',
                'thumbnail' => 'upload/product/thumbnail/18.jpg',
                'price' => 390,
                'offer_price' => 350,
                'short_details' => 'Spicy peri peri marinated chicken grilled perfectly.
Served with garlic mayo.
Ideal for spicy food lovers.
Healthy and tasty.',
                'quantity' => 22,
                'long_details' => '<p>Inspired by African flavors, this peri peri chicken is marinated with chili, garlic, lemon, and herbs for 12 hours before grilling. Served with garlic sauce and fries.</p>',
                'daily_offer' => 'deactive',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 10,
                'title' => 'Tandoori Chicken Half',
                'slug' => 'tandoori-chicken-half',
                'thumbnail' => 'upload/product/thumbnail/19.jpg',
                'price' => 320,
                'offer_price' => 290,
                'short_details' => 'Half tandoori chicken roasted in clay oven.
Traditional desi flavor.
Served with chutney and salad.
Juicy and aromatic.',
                'quantity' => 28,
                'long_details' => '<p>Marinated with yogurt, lemon, and Indian spices, then roasted in a tandoor. Smoky exterior and tender inside make it a classic grill dish.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 4,
                'title' => 'Chocolate Mousse Cup',
                'slug' => 'chocolate-mousse-cup',
                'thumbnail' => 'upload/product/thumbnail/20.jpg',
                'price' => 180,
                'offer_price' => 150,
                'short_details' => 'Light and creamy chocolate mousse dessert.
Served chilled.
Perfect after-meal sweetness.
Customer favorite.',
                'quantity' => 40,
                'long_details' => '<p>Made from dark chocolate, whipped cream, and eggs, this mousse offers a velvety texture and rich flavor. Served cold in elegant cups.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 9,
                'title' => 'Mutton Biryani Premium',
                'slug' => 'mutton-biryani-premium',
                'thumbnail' => 'upload/product/thumbnail/21.jpg',
                'price' => 480,
                'offer_price' => 440,
                'short_details' => 'Premium mutton biryani cooked on dum.
Long-grain basmati rice and tender meat.
Royal aroma.
Served with salad and raita.',
                'quantity' => 35,
                'long_details' => '<p>Slow-cooked mutton and basmati rice layered with saffron milk and fried onions. The result is a rich, flavorful biryani bursting with traditional aroma.</p>',
                'daily_offer' => 'deactive',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 10,
                'title' => 'Lemon Herb Fish Grill',
                'slug' => 'lemon-herb-fish-grill',
                'thumbnail' => 'upload/product/thumbnail/22.jpg',
                'price' => 400,
                'offer_price' => 360,
                'short_details' => 'Fresh fish fillet grilled with lemon herb butter.
Light, healthy, and flavorful.
Served with sautéed vegetables.
Perfect diet option.',
                'quantity' => 26,
                'long_details' => '<p>Boneless fish grilled with butter, garlic, and lemon juice. High in protein and low in oil, perfect for health-conscious customers.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 3,
                'title' => 'Tandoori Chicken Pizza',
                'slug' => 'tandoori-chicken-pizza',
                'thumbnail' => 'upload/product/thumbnail/23.jpg',
                'price' => 530,
                'offer_price' => 490,
                'short_details' => 'Pizza topped with spicy tandoori chicken.
Indian fusion flavor.
Loaded with cheese.
Oven-baked to perfection.',
                'quantity' => 22,
                'long_details' => '<p>This pizza combines the flavors of tandoori chicken and Italian base, topped with mozzarella, onions, and coriander. Smoky, cheesy, and satisfying.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 1,
                'title' => 'Zinger Tower Burger',
                'slug' => 'zinger-tower-burger',
                'thumbnail' => 'upload/product/thumbnail/24.jpg',
                'price' => 340,
                'offer_price' => 310,
                'short_details' => 'Double layer crispy chicken burger.
Extra crunchy coating.
Served with fries.
Super satisfying meal.',
                'quantity' => 20,
                'long_details' => '<p>A massive burger with two crispy chicken fillets, cheese, lettuce, and spicy mayo. Popular choice among youth for its crunch and flavor.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 4,
                'title' => 'Strawberry Cheesecake Slice',
                'slug' => 'strawberry-cheesecake-slice',
                'thumbnail' => 'upload/product/thumbnail/25.jpg',
                'price' => 230,
                'offer_price' => 200,
                'short_details' => 'Smooth cheesecake with strawberry topping.
Creamy and delicious.
Perfect dessert item.
Freshly made daily.',
                'quantity' => 35,
                'long_details' => '<p>Our creamy cheesecake is baked slowly and topped with strawberry glaze. Sweet, tangy, and melt-in-mouth texture.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 9,
                'title' => 'Chicken Tehari Spicy',
                'slug' => 'chicken-tehari-spicy',
                'thumbnail' => 'upload/product/thumbnail/26.jpg',
                'price' => 260,
                'offer_price' => 230,
                'short_details' => 'Spicy chicken tehari cooked in aromatic rice.
Traditional Bangladeshi flavor.
Served with salad.
Perfect lunch item.',
                'quantity' => 40,
                'long_details' => '<p>Boneless chicken cooked with basmati rice and traditional spices to give an authentic Bangladeshi tehari flavor. Simple yet delicious.</p>',
                'daily_offer' => 'deactive',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 10,
                'title' => 'Mixed Grill Platter',
                'slug' => 'mixed-grill-platter',
                'thumbnail' => 'upload/product/thumbnail/27.jpg',
                'price' => 580,
                'offer_price' => 540,
                'short_details' => 'Combo of chicken, beef, and fish grill.
Served with dips and salad.
Full meal platter.
Best for group dining.',
                'quantity' => 15,
                'long_details' => '<p>This platter includes BBQ chicken, grilled beef, and lemon fish served with coleslaw, fries, and garlic mayo. Perfect for sharing.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'chef_id' => rand(1, 10),
                'category_id' => 1,
                'title' => 'Beef Cheese Burger',
                'slug' => 'beef-cheese-burger',
                'thumbnail' => 'upload/product/thumbnail/28.jpg',
                'price' => 330,
                'offer_price' => 290,
                'short_details' => 'Thick beef patty with double cheese.
                    Classic American-style burger.
                    Served with fries.
                    Loaded and juicy.',
                'quantity' => 20,
                'long_details' => '<p>Beef patty grilled and topped with double cheddar cheese, lettuce, tomato, and onion. A fulfilling burger for true meat lovers.</p>',
                'daily_offer' => 'active',
                'food_menu' => 'active',
                'status' => 'active',
                'created_at' => now(),
            ],

        ]);
    }
}
