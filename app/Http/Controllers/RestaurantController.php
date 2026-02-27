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

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('cuisine_type', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        if ($request->has('cuisine')) {
            $cuisine = $request->get('cuisine');
            if ($cuisine !== 'all') {
                $query->where('cuisine_type', 'like', "%{$cuisine}%");
            }
        }

        $restaurants = $query->latest()->paginate(12)->appends($request->query());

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
