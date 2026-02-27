<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\User;
use App\Services\RecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecommendationServiceTest extends TestCase
{
    use RefreshDatabase;

    private RecommendationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RecommendationService();
    }

    public function test_it_recommends_restaurants_based_on_past_orders()
    {
        $user = User::factory()->create();
        
        // Create categories
        $italianCategory = Category::forceCreate(['name' => 'Italian', 'slug' => 'italian']);
        $mexicanCategory = Category::forceCreate(['name' => 'Mexican', 'slug' => 'mexican']);

        // Create restaurants
        $italianRestaurant = Restaurant::forceCreate([
            'name' => 'Italian Place', 
            'cuisine_type' => 'Italian'
        ]);
        $mexicanRestaurant = Restaurant::forceCreate([
            'name' => 'Mexican Place', 
            'cuisine_type' => 'Mexican'
        ]);
        $otherRestaurant = Restaurant::forceCreate([
            'name' => 'Other Place', 
            'cuisine_type' => 'Other'
        ]);

        // Create menu items
        $italianItem = MenuItem::forceCreate([
            'restaurant_id' => $italianRestaurant->id,
            'category_id' => $italianCategory->id,
            'name' => 'Pizza',
            'price' => 10,
            'is_available' => true
        ]);
        
        $mexicanItem = MenuItem::forceCreate([
            'restaurant_id' => $mexicanRestaurant->id,
            'category_id' => $mexicanCategory->id,
            'name' => 'Tacos',
            'price' => 5,
            'is_available' => true
        ]);

        // User orders Italian food multiple times
        $order1 = Order::forceCreate(['user_id' => $user->id, 'restaurant_id' => $italianRestaurant->id, 'total_amount' => 10, 'status' => 'delivered', 'order_number' => 'ORD-1', 'delivery_address' => 'Test']);
        OrderItem::forceCreate(['order_id' => $order1->id, 'menu_item_id' => $italianItem->id, 'quantity' => 1, 'price' => 10]);
        
        $order2 = Order::forceCreate(['user_id' => $user->id, 'restaurant_id' => $italianRestaurant->id, 'total_amount' => 10, 'status' => 'delivered', 'order_number' => 'ORD-2', 'delivery_address' => 'Test']);
        OrderItem::forceCreate(['order_id' => $order2->id, 'menu_item_id' => $italianItem->id, 'quantity' => 1, 'price' => 10]);

        $recommendations = $this->service->getRecommendedRestaurants($user);

        // Should return the Italian restaurant because of past orders in that category
        $this->assertTrue($recommendations->contains('id', $italianRestaurant->id));
        // Might also return others if there are no other targeted signals, but it should definitely prioritize the Italian one if we test sorting properly.
    }

    public function test_it_recommends_menu_items_based_on_highly_rated_restaurants()
    {
        $user = User::factory()->create();

        $category = Category::forceCreate(['name' => 'General', 'slug' => 'general']);
        $restaurant = Restaurant::forceCreate([
            'name' => 'Rated Place', 
            'cuisine_type' => 'General'
        ]);
        
        $item = MenuItem::forceCreate([
            'restaurant_id' => $restaurant->id,
            'category_id' => $category->id,
            'name' => 'Fries',
            'price' => 3,
            'is_available' => true
        ]);

        // User gave a 5-star review to this restaurant
        Review::forceCreate([
            'user_id' => $user->id,
            'restaurant_id' => $restaurant->id,
            'rating' => 5,
            'comment' => 'Great!'
        ]);

        $recommendedItems = $this->service->getRecommendedMenuItems($user);

        // The item from the highly-rated restaurant should be in the recommendations
        $this->assertTrue($recommendedItems->contains('id', $item->id));
    }
}
