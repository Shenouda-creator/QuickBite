<?php

namespace App\Services;

use App\Models\User;
use App\Models\Restaurant;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class RecommendationService
{
    /**
     * Get recommended restaurants for a user based on their order history and likes.
     *
     * @param User $user
     * @param int $limit
     * @return Collection
     */
    public function getRecommendedRestaurants(User $user, int $limit = 5): Collection
    {
        // 1. Find categories the user frequently orders from
        $preferredCategories = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('orders.user_id', $user->id)
            ->select('menu_items.category_id', DB::raw('count(*) as count'))
            ->groupBy('menu_items.category_id')
            ->orderByDesc('count')
            ->limit(3)
            ->pluck('category_id');

        // 2. Find restaurants the user has highly rated
        $highlyRatedRestaurantIds = DB::table('reviews')
            ->where('user_id', $user->id)
            ->where('rating', '>=', 4)
            ->pluck('restaurant_id');

        // 3. Find restaurants with items the user has liked
        $likedItemRestaurantIds = DB::table('menu_item_user')
            ->join('menu_items', 'menu_item_user.menu_item_id', '=', 'menu_items.id')
            ->where('menu_item_user.user_id', $user->id)
            ->pluck('menu_items.restaurant_id');

        // Combine positive signals
        $positiveRestaurantIds = $highlyRatedRestaurantIds->concat($likedItemRestaurantIds)->unique();

        // 4. Build the query to find recommended restaurants
        $query = Restaurant::query();

        // Prioritize restaurants with preferred categories, or ones they already like
        if ($preferredCategories->isNotEmpty() || $positiveRestaurantIds->isNotEmpty()) {
            $query->where(function ($q) use ($preferredCategories, $positiveRestaurantIds) {
                if ($positiveRestaurantIds->isNotEmpty()) {
                    $q->orWhereIn('id', $positiveRestaurantIds);
                }
                
                if ($preferredCategories->isNotEmpty()) {
                    $q->orWhereHas('menuItems', function ($q2) use ($preferredCategories) {
                        $q2->whereIn('category_id', $preferredCategories);
                    });
                }
            });
        }

        // Order by overall rating as a fallback/tiebreaker
        return $query->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recommended menu items for a user.
     *
     * @param User $user
     * @param int $limit
     * @return Collection
     */
    public function getRecommendedMenuItems(User $user, int $limit = 6): Collection
    {
        // 1. Get user's preferred categories from past orders
        $preferredCategories = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('orders.user_id', $user->id)
            ->select('menu_items.category_id', DB::raw('count(*) as count'))
            ->groupBy('menu_items.category_id')
            ->orderByDesc('count')
            ->limit(3)
            ->pluck('category_id');

        // 2. Get items the user recently ordered so we don't necessarily recommend the exact same thing (optional, but good for discovery), or maybe we DO want to recommend it. Let's exclude recent exact matches just to show new things, or include them if they order it a lot.
        // For now, let's just find highly rated items in their preferred categories, or from restaurants they like.
        
        $highlyRatedRestaurantIds = DB::table('reviews')
            ->where('user_id', $user->id)
            ->where('rating', '>=', 4)
            ->pluck('restaurant_id');

        $query = MenuItem::query()
            ->where('menu_items.is_available', true)
            ->with(['restaurant', 'category']);

        if ($preferredCategories->isNotEmpty() || $highlyRatedRestaurantIds->isNotEmpty()) {
             $query->where(function($q) use ($preferredCategories, $highlyRatedRestaurantIds) {
                 if ($preferredCategories->isNotEmpty()) {
                     $q->orWhereIn('menu_items.category_id', $preferredCategories);
                 }
                 if ($highlyRatedRestaurantIds->isNotEmpty()) {
                     $q->orWhereIn('menu_items.restaurant_id', $highlyRatedRestaurantIds);
                 }
             });
        }

        // Add some popularity metric. We don't have item reviews, but we have order counts if we want, or restaurant ratings.
        // For now, randomly order among the top matches to keep it fresh, or order by restaurant rating.
        // Let's order by restaurant rating to ensure quality.
        
        return $query->addSelect([
            'avg_rating' => DB::table('reviews')
                ->select(DB::raw('AVG(rating)'))
                ->whereColumn('restaurant_id', 'menu_items.restaurant_id')
        ])
        ->orderByDesc('avg_rating')
        ->inRandomOrder()
        ->limit($limit)
        ->get();
    }
}
