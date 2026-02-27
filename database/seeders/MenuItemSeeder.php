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
                'image' => null,
            ],
            [
                'name' => 'Supreme Pepperoni Pizza',
                'description' => 'Hand-tossed dough, premium pepperoni, mozzarella, tomato sauce',
                'price' => 18.99,
                'category' => 'pizza',
                'image' => null,
            ],
            [
                'name' => 'Premium Sushi Platter',
                'description' => '12 pieces of fresh salmon and tuna nigiri with wasabi and soy sauce',
                'price' => 24.99,
                'category' => 'sushi',
                'image' => null,
            ],
            [
                'name' => 'Pad Thai Noodles',
                'description' => 'Rice noodles, shrimp, tofu, peanuts, bean sprouts, lime',
                'price' => 14.99,
                'category' => 'asian',
                'image' => null,
            ],
            [
                'name' => 'Crispy Chicken Burger',
                'description' => 'Crispy chicken breast, coleslaw, pickles, spicy mayo on brioche bun',
                'price' => 11.99,
                'category' => 'burger',
                'image' => null,
            ],
            [
                'name' => 'Margherita Pizza',
                'description' => 'Fresh mozzarella, tomatoes, basil, olive oil on thin crust',
                'price' => 15.99,
                'category' => 'pizza',
                'image' => null,
            ],
            [
                'name' => 'Beef Tacos',
                'description' => 'Seasoned ground beef, lettuce, cheese, salsa, sour cream (3 pieces)',
                'price' => 9.99,
                'category' => 'mexican',
                'image' => null,
            ],
            [
                'name' => 'Chocolate Lava Cake',
                'description' => 'Warm chocolate cake with molten center, vanilla ice cream',
                'price' => 7.99,
                'category' => 'desserts',
                'image' => null,
            ],
            [
                'name' => 'California Roll',
                'description' => 'Crab, avocado, cucumber wrapped in rice and seaweed (8 pieces)',
                'price' => 10.99,
                'category' => 'sushi',
                'image' => null,
            ],
            [
                'name' => 'Chicken Fried Rice',
                'description' => 'Wok-fried rice with chicken, vegetables, egg, soy sauce',
                'price' => 12.99,
                'category' => 'asian',
                'image' => null,
            ],
            [
                'name' => 'BBQ Bacon Burger',
                'description' => 'Beef patty, crispy bacon, BBQ sauce, onion rings, cheddar',
                'price' => 13.99,
                'category' => 'burger',
                'image' => null,
            ],
            [
                'name' => 'Tiramisu',
                'description' => 'Classic Italian dessert with coffee-soaked ladyfingers and mascarpone',
                'price' => 8.99,
                'category' => 'desserts',
                'image' => null,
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
