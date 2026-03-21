<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\MenuItem;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class SearchController extends Controller
{
    public function suggestions(Request $request)
    {
        $q = $request->get('q');
        $type = $request->get('type', 'restaurants');
        $limit = 8;

        if (empty($q)) {
            return response()->json([]);
        }

        $results = [];

        switch ($type) {
            case 'restaurants':
                $results = Restaurant::where('name', 'like', "%{$q}%")
                    ->orWhere('cuisine_type', 'like', "%{$q}%")
                    ->take($limit)
                    ->get(['id', 'name as text', 'image', 'rating']);
                
                foreach ($results as $item) {
                    $item->url = route('restaurants.show', $item->id);
                    $item->image_url = $item->image ? Storage::url($item->image) : asset('images/default-restaurant.jpg');
                }
                break;

            case 'menu_items':
                $results = MenuItem::where('name', 'like', "%{$q}%")
                    ->take($limit)
                    ->get(['id', 'name as text', 'image', 'price', 'restaurant_id']);
                
                foreach ($results as $item) {
                    $item->url = route('restaurants.show', $item->restaurant_id);
                    $item->image_url = $item->image ? Storage::url($item->image) : asset('images/clean-plate.jpg');
                }
                break;

            case 'admin_users':
                $results = User::where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->take($limit)
                    ->get(['id', 'name as text', 'email', 'avatar']);
                
                foreach ($results as $item) {
                    $item->url = route('admin.users.show', $item->id);
                    $item->image_url = $item->avatar ? Storage::url($item->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($item->text);
                }
                break;

            case 'admin_categories':
                $results = Category::where('name', 'like', "%{$q}%")
                    ->take($limit)
                    ->get(['id', 'name as text', 'slug']);
                
                foreach ($results as $item) {
                    $item->url = route('admin.categories.edit', $item->id);
                }
                break;

            case 'admin_restaurants':
                $results = Restaurant::where('name', 'like', "%{$q}%")
                    ->take($limit)
                    ->get(['id', 'name as text', 'image']);
                
                foreach ($results as $item) {
                    $item->url = route('admin.restaurants.edit', $item->id);
                    $item->image_url = $item->image ? Storage::url($item->image) : asset('images/default-restaurant.jpg');
                }
                break;
        }

        return response()->json($results);
    }
}
