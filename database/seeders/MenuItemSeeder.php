<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Restaurant;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have categories and restaurants
        $categories = Category::all();
        $restaurants = Restaurant::all();

        if ($categories->isEmpty() || $restaurants->isEmpty()) {
            $this->command->warn('Please seed Categories and Restaurants first!');
            return;
        }

        $menuItems = [
            [
                'name' => 'Classic Smash Burger',
                'description' => 'Double beef patty, cheddar cheese, fresh lettuce, tomato, special sauce',
                'price' => 12.99,
                'category' => 'burger',
                'image' => 'assets/food/classic_smash_burger.png',
            ],
            [
                'name' => 'Supreme Pepperoni Pizza',
                'description' => 'Hand-tossed dough, premium pepperoni, mozzarella, tomato sauce',
                'price' => 18.99,
                'category' => 'pizza',
                'image' => 'assets/food/supreme_pepperoni_pizza.png',
            ],
            [
                'name' => 'Premium Sushi Platter',
                'description' => '12 pieces of fresh salmon and tuna nigiri with wasabi and soy sauce',
                'price' => 24.99,
                'category' => 'sushi',
                'image' => 'assets/food/premium_sushi_platter.png',
            ],
            [
                'name' => 'Pad Thai Noodles',
                'description' => 'Rice noodles, shrimp, tofu, peanuts, bean sprouts, lime',
                'price' => 14.99,
                'category' => 'asian',
                'image' => 'assets/food/pad_thai_noodles.png',
            ],
            [
                'name' => 'Crispy Chicken Burger',
                'description' => 'Crispy chicken breast, coleslaw, pickles, spicy mayo on brioche bun',
                'price' => 11.99,
                'category' => 'burger',
                'image' => 'assets/food/crispy_chicken_burger.png',
            ],
            [
                'name' => 'Margherita Pizza',
                'description' => 'Fresh mozzarella, tomatoes, basil, olive oil on thin crust',
                'price' => 15.99,
                'category' => 'pizza',
                'image' => 'assets/food/margherita_pizza.png',
            ],
            [
                'name' => 'Beef Tacos',
                'description' => 'Seasoned ground beef, lettuce, cheese, salsa, sour cream (3 pieces)',
                'price' => 9.99,
                'category' => 'mexican',
                'image' => 'assets/food/beef_tacos.png',
            ],
            [
                'name' => 'Chocolate Lava Cake',
                'description' => 'Warm chocolate cake with molten center, vanilla ice cream',
                'price' => 7.99,
                'category' => 'desserts',
                'image' => 'assets/food/chocolate_lava_cake.png',
            ],
            [
                'name' => 'California Roll',
                'description' => 'Crab, avocado, cucumber wrapped in rice and seaweed (8 pieces)',
                'price' => 10.99,
                'category' => 'sushi',
                'image' => 'assets/food/california_roll.png',
            ],
            [
                'name' => 'Chicken Fried Rice',
                'description' => 'Wok-fried rice with chicken, vegetables, egg, soy sauce',
                'price' => 12.99,
                'category' => 'asian',
                'image' => 'assets/food/chicken_fried_rice.png',
            ],
            [
                'name' => 'BBQ Bacon Burger',
                'description' => 'Beef patty, crispy bacon, BBQ sauce, onion rings, cheddar',
                'price' => 13.99,
                'category' => 'burger',
                'image' => 'assets/food/bbq_bacon_burger.png',
            ],
            [
                'name' => 'Tiramisu',
                'description' => 'Classic Italian dessert with coffee-soaked ladyfingers and mascarpone',
                'price' => 8.99,
                'category' => 'desserts',
                'image' => 'assets/food/tiramisu.png',
            ],
        ];

        foreach ($menuItems as $item) {
            // Find category by slug
            $category = $categories->firstWhere('slug', $item['category']);
            
            if (!$category) {
                continue;
            }

            // Assign to random restaurant
            $restaurant = $restaurants->random();

            MenuItem::create([
                'restaurant_id' => $restaurant->id,
                'category_id' => $category->id,
                'name' => $item['name'],
                'description' => $item['description'],
                'price' => $item['price'],
                'image' => $item['image'],
                'is_available' => true,
            ]);
        }

        $this->command->info('Menu items seeded successfully!');
    }
}
