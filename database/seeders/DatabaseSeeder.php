<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Categories with Real Names
        $categoriesData = [
            ['name' => 'Pizza', 'slug' => 'pizza', 'image' => 'assets/categories/pizza.png'],
            ['name' => 'Sushi', 'slug' => 'sushi', 'image' => 'assets/categories/sushi.png'],
            ['name' => 'Burgers', 'slug' => 'burgers', 'image' => 'assets/categories/burgers.png'],
            ['name' => 'Indian', 'slug' => 'indian', 'image' => 'assets/categories/indian.png'],
            ['name' => 'Chinese', 'slug' => 'chinese', 'image' => 'assets/categories/chinese.png'],
            ['name' => 'Healthy', 'slug' => 'healthy', 'image' => 'assets/categories/healthy.png'],
            ['name' => 'Desserts', 'slug' => 'desserts', 'image' => 'assets/categories/desserts.png'],
            ['name' => 'Coffee & Tea', 'slug' => 'coffee-tea', 'image' => 'assets/categories/coffee.png'],
        ];

        $categories = collect($categoriesData)->map(fn($data) => \App\Models\Category::updateOrCreate(['slug' => $data['slug']], $data));

        // 2. Seed Restaurants with Real Names
        $restaurantsData = [
            [
                'name' => 'The Pizza Pit',
                'description' => 'Authentic wood-fired pizzas with the freshest ingredients.',
                'cuisine_type' => 'Italian',
                'delivery_time' => '25-40 min',
                'menu' => [
                    ['name' => 'Margherita Pizza', 'price' => 12.99, 'badge' => 'Best Seller'],
                    ['name' => 'Pepperoni Feast', 'price' => 15.99, 'badge' => 'Hot'],
                    ['name' => 'Garlic Breadsticks', 'price' => 5.99],
                ],
                'category_slug' => 'pizza'
            ],
            [
                'name' => 'Sushi Zen',
                'description' => 'Premium sushi and Japanese delicacies crafted with precision.',
                'cuisine_type' => 'Japanese',
                'delivery_time' => '30-50 min',
                'menu' => [
                    ['name' => 'Dragon Roll', 'price' => 14.50, 'badge' => 'New'],
                    ['name' => 'California Roll', 'price' => 11.00],
                    ['name' => 'Miso Soup', 'price' => 3.99],
                ],
                'category_slug' => 'sushi'
            ],
            [
                'name' => 'Burger Barn',
                'description' => 'Juicy, hand-crafted burgers that will satisfy any craving.',
                'cuisine_type' => 'American',
                'delivery_time' => '20-35 min',
                'menu' => [
                    ['name' => 'Classic Cheeseburger', 'price' => 10.99, 'badge' => 'Best Seller'],
                    ['name' => 'Bacon BBQ Burger', 'price' => 13.99, 'badge' => 'Hot'],
                    ['name' => 'Chocolate Milkshake', 'price' => 4.99],
                ],
                'category_slug' => 'burgers'
            ],
            [
                'name' => 'Tikka Town',
                'description' => 'A vibrant taste of India with aromatic spices and traditional recipes.',
                'cuisine_type' => 'Indian',
                'delivery_time' => '35-55 min',
                'menu' => [
                    ['name' => 'Butter Chicken', 'price' => 16.99, 'badge' => 'Best Seller'],
                    ['name' => 'Garlic Naan', 'price' => 3.50],
                    ['name' => 'Lamb Curry', 'price' => 18.00, 'badge' => 'Hot'],
                ],
                'category_slug' => 'indian'
            ],
            [
                'name' => 'Golden Dragon',
                'description' => 'Classic Chinese takeout favorites done right.',
                'cuisine_type' => 'Chinese',
                'delivery_time' => '25-45 min',
                'menu' => [
                    ['name' => 'Kung Pao Chicken', 'price' => 13.50, 'badge' => 'Hot'],
                    ['name' => 'Vegetable Lo Mein', 'price' => 11.99],
                    ['name' => 'Spring Rolls (3pcs)', 'price' => 4.50],
                ],
                'category_slug' => 'chinese'
            ],
        ];

        foreach ($restaurantsData as $rData) {
            $menu = $rData['menu'];
            $cSlug = $rData['category_slug'];
            unset($rData['menu'], $rData['category_slug']);
            
            $restaurant = \App\Models\Restaurant::factory()->create($rData);
            $category = $categories->firstWhere('slug', $cSlug);

            foreach ($menu as $item) {
                \App\Models\MenuItem::factory()->create(array_merge($item, [
                    'restaurant_id' => $restaurant->id,
                    'category_id' => $category ? $category->id : null,
                ]));
            }
        }

        // 3. Seed Roles and Permissions
        $roles = [
            ['name' => 'Admin', 'slug' => 'admin'],
            ['name' => 'Manager', 'slug' => 'manager'],
            ['name' => 'Delivery', 'slug' => 'delivery'],
            ['name' => 'Customer', 'slug' => 'customer'],
        ];

        foreach ($roles as $roleData) {
            $role = \App\Models\Role::create($roleData);
            
            // Create specific permissions for Admin, generic for others
            if ($role->slug === 'admin') {
                $perms = [
                    ['name' => 'Manage All', 'slug' => 'manage-all'],
                    ['name' => 'View Analytics', 'slug' => 'view-analytics'],
                ];
                foreach ($perms as $p) {
                    $perm = \App\Models\Permission::create($p);
                    $role->permissions()->attach($perm);
                }
            } else {
                $permissions = \App\Models\Permission::factory(3)->create();
                $role->permissions()->attach($permissions);
            }
        }

        // 4. Seed Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'QuickBite'],
            ['key' => 'contact_email', 'value' => 'hello@quickbite.com'],
            ['key' => 'currency', 'value' => 'USD'],
            ['key' => 'delivery_fee_base', 'value' => '4.99'],
            ['key' => 'min_order_value', 'value' => '10.00'],
            ['key' => 'maintenance_mode', 'value' => '0'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::create($setting);
        }
    }
}
