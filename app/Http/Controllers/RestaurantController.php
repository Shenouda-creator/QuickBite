<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;

class RestaurantController extends Controller
{
    /**
     * Show the restaurants list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $featuredRestaurants = Restaurant::where('is_featured', true)->take(4)->get();
        
        $query = Restaurant::query();

        // Search Logic
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('cuisine_type', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereJsonContains('tags', $search);
            });
        }

        // Cuisine Filtering
        if ($request->filled('cuisine') && $request->cuisine !== 'all') {
            $query->where('cuisine_type', 'like', "%{$request->cuisine}%");
        }

        // Sorting Logic
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'rating':
                $query->orderByDesc('rating');
                break;
            case 'delivery_time':
                $query->orderBy('delivery_time');
                break;
            case 'min_order':
                $query->orderBy('min_order');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $restaurants = $query->paginate(12)->appends($request->query());

        return view('restaurants.index', compact('restaurants', 'featuredRestaurants'));
    }

    /**
     * Show the restaurant detail.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show($id)
    {
        $restaurant = Restaurant::with(['menuItems.category', 'reviews.user'])
            ->findOrFail($id);
            
        return view('restaurants.show', compact('restaurant'));
    }
}
