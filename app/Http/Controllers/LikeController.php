<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    /**
     * Toggle like for a menu item.
     *
     * @param  \App\Models\MenuItem  $menuItem
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggle(MenuItem $menuItem)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Please login to like items.'], 401);
        }

        $user = Auth::user();
        
        if ($user->likedMenuItems()->where('menu_item_id', $menuItem->id)->exists()) {
            $user->likedMenuItems()->detach($menuItem->id);
            $liked = false;
        } else {
            $user->likedMenuItems()->attach($menuItem->id);
            $liked = true;
        }

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'message' => $liked ? 'Item added to favorites!' : 'Item removed from favorites!'
        ]);
    }
}
