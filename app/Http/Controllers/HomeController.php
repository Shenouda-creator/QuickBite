<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(RecommendationService $recommendationService)
    {
        $categories = \App\Models\Category::take(6)->get();
        // Fetch featured or latest menu items (limit 8)
        $popularItems = \App\Models\MenuItem::with(['restaurant', 'category'])
            ->where('is_available', true)
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'restaurants' => \App\Models\Restaurant::count(),
            'customers' => \App\Models\User::count(),
            'delivery_time' => '30 min', // This could be dynamic based on settings
        ];

        $recommendedRestaurants = collect();
        $recommendedItems = collect();

        if (Auth::check()) {
            $user = Auth::user();
            $recommendedRestaurants = $recommendationService->getRecommendedRestaurants($user, 4);
            $recommendedItems = $recommendationService->getRecommendedMenuItems($user, 4);
        }

        return view('home', compact('categories', 'popularItems', 'stats', 'recommendedRestaurants', 'recommendedItems'));
    }
}
