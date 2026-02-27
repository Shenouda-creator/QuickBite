<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Restaurant;
use App\Models\MenuItem;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Categories
        $categories = [
            ['name' => 'Burgers', 'slug' => 'burgers'],
            ['name' => 'Pizza', 'slug' => 'pizza'],
            ['name' => 'Sushi', 'slug' => 'sushi'],
            ['name' => 'Asian', 'slug' => 'asian'],
            ['name' => 'Mexican', 'slug' => 'mexican'],
            ['name' => 'Desserts', 'slug' => 'desserts'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Create Restaurants
        $restaurants = [
            [
                'name' => 'Burger House',
                'cuisine_type' => 'American',
                'rating' => 4.8,
                'delivery_time' => '25-35 min',
                'delivery_fee' => 2.99,
                'min_order' => 10.00,
                'is_featured' => true,
            ],
            [
                'name' => 'Pizza Palace',
                'cuisine_type' => 'Italian',
                'rating' => 4.9,
                'delivery_time' => '30-40 min',
                'delivery_fee' => 3.99,
                'min_order' => 15.00,
                'is_featured' => true,
            ],
            [
                'name' => 'Sushi Master',
                'cuisine_type' => 'Japanese',
                'rating' => 4.7,
                'delivery_time' => '35-45 min',
                'delivery_fee' => 4.99,
                'min_order' => 20.00,
                'is_featured' => false,
            ],
            [
                'name' => 'Thai Garden',
                'cuisine_type' => 'Thai',
                'rating' => 4.6,
                'delivery_time' => '30-40 min',
                'delivery_fee' => 3.49,
                'min_order' => 12.00,
                'is_featured' => false,
            ],
        ];


        foreach ($restaurants as $rest) {
            Restaurant::firstOrCreate(['name' => $rest['name']], $rest);
        }

        // Get created records
        $categoriesMap = Category::pluck('id', 'slug');
        $restaurantsMap = Restaurant::pluck('id', 'name');

        // Create Menu Items
        $menuItems = [
            [
                'restaurant' => 'Burger House',
                'category' => 'burgers',
                'name' => 'Classic Smash Burger',
                'description' => 'Double beef patty, cheddar cheese, fresh lettuce, tomato, special sauce',
                'price' => 12.99,
            ],
            [
                'restaurant' => 'Burger House',
                'category' => 'burgers',
                'name' => 'Crispy Chicken Burger',
                'description' => 'Crispy chicken breast, coleslaw, pickles, spicy mayo on brioche bun',
                'price' => 11.99,
            ],
            [
                'restaurant' => 'Burger House',
                'category' => 'burgers',
                'name' => 'BBQ Bacon Burger',
                'description' => 'Beef patty, crispy bacon, BBQ sauce, onion rings, cheddar',
                'price' => 13.99,
            ],
            [
                'restaurant' => 'Pizza Palace',
                'category' => 'pizza',
                'name' => 'Supreme Pepperoni Pizza',
                'description' => 'Hand-tossed dough, premium pepperoni, mozzarella, tomato sauce',
                'price' => 18.99,
            ],
            [
                'restaurant' => 'Pizza Palace',
                'category' => 'pizza',
                'name' => 'Margherita Pizza',
                'description' => 'Fresh mozzarella, tomatoes, basil, olive oil on thin crust',
                'price' => 15.99,
            ],
            [
                'restaurant' => 'Sushi Master',
                'category' => 'sushi',
                'name' => 'Premium Sushi Platter',
                'description' => '12 pieces of fresh salmon and tuna nigiri with wasabi and soy sauce',
                'price' => 24.99,
            ],
            [
                'restaurant' => 'Sushi Master',
                'category' => 'sushi',
                'name' => 'California Roll',
                'description' => 'Crab, avocado, cucumber wrapped in rice and seaweed (8 pieces)',
                'price' => 10.99,
            ],
            [
                'restaurant' => 'Thai Garden',
                'category' => 'asian',
                'name' => 'Pad Thai Noodles',
                'description' => 'Rice noodles, shrimp, tofu, peanuts, bean sprouts, lime',
                'price' => 14.99,
            ],
            [
                'restaurant' => 'Thai Garden',
                'category' => 'asian',
                'name' => 'Chicken Fried Rice',
                'description' => 'Wok-fried rice with chicken, vegetables, egg, soy sauce',
                'price' => 12.99,
            ],
            [
                'restaurant' => 'Pizza Palace',
                'category' => 'mexican',
                'name' => 'Beef Tacos',
                'description' => 'Seasoned ground beef, lettuce, cheese, salsa, sour cream (3 pieces)',
                'price' => 9.99,
            ],
            [
                'restaurant' => 'Pizza Palace',
                'category' => 'desserts',
                'name' => 'Chocolate Lava Cake',
                'description' => 'Warm chocolate cake with molten center, vanilla ice cream',
                'price' => 7.99,
            ],
            [
                'restaurant' => 'Pizza Palace',
                'category' => 'desserts',
                'name' => 'Tiramisu',
                'description' => 'Classic Italian dessert with coffee-soaked ladyfingers and mascarpone',
                'price' => 8.99,
            ],
        ];

        foreach ($menuItems as $item) {
            if (!isset($categoriesMap[$item['category']]) || !isset($restaurantsMap[$item['restaurant']])) {
                continue;
            }

            MenuItem::updateOrCreate(
                ['name' => $item['name']],
                [
                    'restaurant_id' => $restaurantsMap[$item['restaurant']],
                    'category_id' => $categoriesMap[$item['category']],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'is_available' => true,
                ]
            );
        }

        $this->command->info('Sample data seeded successfully!');
        $this->command->info('Categories: ' . Category::count());
        $this->command->info('Restaurants: ' . Restaurant::count());
        $this->command->info('Menu Items: ' . MenuItem::count());
    }
}
