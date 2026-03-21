<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Restaurant>
 */
class RestaurantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'description' => $this->faker->paragraph(),
            'image' => 'https://api.dicebear.com/7.x/initials/svg?seed=' . urlencode($this->faker->company()),
            'cuisine_type' => $this->faker->randomElement(['Italian', 'Chinese', 'Mexican', 'Indian', 'American', 'Japanese']),
            'rating' => $this->faker->randomFloat(2, 1, 5),
            'review_count' => $this->faker->numberBetween(0, 500),
            'delivery_time' => $this->faker->numberBetween(15, 60) . '-' . $this->faker->numberBetween(61, 90) . ' min',
            'delivery_fee' => $this->faker->randomFloat(2, 0, 10),
            'min_order' => $this->faker->randomFloat(2, 5, 20),
            'is_featured' => $this->faker->boolean(20),
            'promo' => $this->faker->optional()->sentence(),
            'tags' => $this->faker->randomElements(['Healthy', 'Fast Food', 'Vegetarian', 'Vegan', 'Halal', 'Organic'], $this->faker->numberBetween(1, 4)),
        ];
    }
}
