<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            [
                'name' => 'Burger House',
                'cuisine_type' => 'American',
                'rating' => 4.8,
                'review_count' => 324,
                'delivery_time' => '20-30',
                'delivery_fee' => 2.99,
                'min_order' => 15,
                'image' => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=600',
                'is_featured' => true,
                'promo' => '20% OFF',
                'tags' => ['Burgers', 'Fast Food']
            ],
            [
                'name' => 'Pizza Palace',
                'cuisine_type' => 'Italian',
                'rating' => 4.9,
                'review_count' => 512,
                'delivery_time' => '25-35',
                'delivery_fee' => 0,
                'min_order' => 20,
                'image' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=600',
                'is_featured' => true,
                'promo' => 'Free Delivery',
                'tags' => ['Pizza', 'Italian']
            ],
            [
                'name' => 'Sushi Master',
                'cuisine_type' => 'Japanese',
                'rating' => 4.7,
                'review_count' => 287,
                'delivery_time' => '30-40',
                'delivery_fee' => 3.99,
                'min_order' => 25,
                'image' => 'https://images.unsplash.com/photo-1579027989536-b7b1f875659b?w=600',
                'is_featured' => true,
                'promo' => null,
                'tags' => ['Sushi', 'Japanese']
            ],
            [
                'name' => 'Thai Garden',
                'cuisine_type' => 'Asian',
                'rating' => 4.6,
                'review_count' => 198,
                'delivery_time' => '25-35',
                'delivery_fee' => 2.49,
                'min_order' => 18,
                'image' => 'https://images.unsplash.com/photo-1552566626-52f8b828add9?w=600',
                'is_featured' => false,
                'promo' => null,
                'tags' => ['Thai', 'Asian']
            ],
            [
                'name' => 'Crispy Crib',
                'cuisine_type' => 'American',
                'rating' => 4.5,
                'review_count' => 156,
                'delivery_time' => '15-25',
                'delivery_fee' => 1.99,
                'min_order' => 12,
                'image' => 'https://images.unsplash.com/photo-1537047902294-62a40c20a6ae?w=600',
                'is_featured' => false,
                'promo' => 'New',
                'tags' => ['Chicken', 'Fast Food']
            ],
            [
                'name' => 'Italiano',
                'cuisine_type' => 'Italian',
                'rating' => 4.8,
                'review_count' => 423,
                'delivery_time' => '30-40',
                'delivery_fee' => 2.99,
                'min_order' => 22,
                'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600',
                'is_featured' => true,
                'promo' => null,
                'tags' => ['Italian', 'Pasta']
            ],
            [
                'name' => 'Noodle House',
                'cuisine_type' => 'Asian',
                'rating' => 4.7,
                'review_count' => 234,
                'delivery_time' => '20-30',
                'delivery_fee' => 2.49,
                'min_order' => 15,
                'image' => 'https://images.unsplash.com/photo-1526318896980-cf78c088247c?w=600',
                'is_featured' => false,
                'promo' => null,
                'tags' => ['Chinese', 'Noodles']
            ],
            [
                'name' => 'Sweet Treats',
                'cuisine_type' => 'Desserts',
                'rating' => 4.8,
                'review_count' => 189,
                'delivery_time' => '15-25',
                'delivery_fee' => 1.99,
                'min_order' => 10,
                'image' => 'https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?w=600',
                'is_featured' => false,
                'promo' => 'New Items',
                'tags' => ['Desserts', 'Bakery']
            ],
            [
                'name' => 'Taco Fiesta',
                'cuisine_type' => 'Mexican',
                'rating' => 4.6,
                'review_count' => 267,
                'delivery_time' => '20-30',
                'delivery_fee' => 2.49,
                'min_order' => 15,
                'image' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=600',
                'is_featured' => false,
                'promo' => null,
                'tags' => ['Mexican', 'Tacos']
            ],
            [
                'name' => 'Dragon Wok',
                'cuisine_type' => 'Asian',
                'rating' => 4.5,
                'review_count' => 178,
                'delivery_time' => '25-35',
                'delivery_fee' => 2.99,
                'min_order' => 18,
                'image' => 'https://images.unsplash.com/photo-1578474846511-04ba529f0b88?w=600',
                'is_featured' => false,
                'promo' => null,
                'tags' => ['Chinese', 'Wok']
            ]
        ];

        foreach ($restaurants as $rest) {
            Restaurant::updateOrCreate(
                ['name' => $rest['name']], 
                $rest
            );
        }
    }
}
