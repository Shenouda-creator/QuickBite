<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'restaurant_id' => Restaurant::factory(),
            'category_id' => Category::factory(),
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 5, 50),
            'old_price' => $this->faker->optional()->randomFloat(2, 55, 100),
            'image' => 'https://api.dicebear.com/7.x/initials/svg?seed=' . urlencode($this->faker->word()),
            'is_available' => $this->faker->boolean(90),
            'badge' => $this->faker->randomElement([null, 'Hot', 'New', 'Best Seller']),
        ];
    }
}
