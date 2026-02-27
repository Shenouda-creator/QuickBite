<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\MenuItem;

use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['cart' => [], 'total' => 0]);
        }

        $cart = $user->cart()->with('items.menuItem')->first();

        if (!$cart) {
            return response()->json(['cart' => [], 'total' => 0]);
        }

        $items = $cart->items->map(function ($item) {
            return [
                'id' => $item->menu_item_id, // Use menu_item_id or cart_item_id based on frontend need. Using menu_item_id to match existing frontend logic for now, but cart_item_id is better for updates.
                'cart_item_id' => $item->id,
                'name' => $item->menuItem->name,
                'price' => (float) $item->menuItem->price,
                'image' => $item->menuItem->image ? \Storage::url($item->menuItem->image) : null,
                'qty' => $item->quantity,
                'restaurant' => $item->menuItem->restaurant->name ?? '',
            ];
        });

        return response()->json([
            'cart' => $items,
            'total' => $items->sum(fn($i) => $i['price'] * $i['qty'])
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'integer|min:1'
        ]);

        $user = Auth::user();
        $cart = $user->cart()->firstOrCreate(['user_id' => $user->id]);

        $cartItem = $cart->items()->where('menu_item_id', $request->menu_item_id)->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $request->quantity ?? 1);
        } else {
            $cart->items()->create([
                'menu_item_id' => $request->menu_item_id,
                'quantity' => $request->quantity ?? 1
            ]);
        }

        return response()->json(['message' => 'Item added to cart']);
    }

    public function update(Request $request, $itemId)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $user = Auth::user();
        $cart = $user->cart()->first();

        if (!$cart) return response()->json(['message' => 'Cart not found'], 404);

        // $itemId here refers to the MENU ITEM ID as per standard RESTful resource update, 
        // OR the CART ITEM ID. Let me check the frontend plan. 
        // Frontend plans to use `updateQty(id, change)`.
        // Let's assume we pass the CART ITEM ID or MENU ITEM ID.
        // To be safe and compatible with previous logic which tracked by 'id' (likely menu item id),
        // I will search by menu_item_id first since the frontend `addToCart` used that.
        
        // Actually, for better practice, let's try to find by menu_item_id in the cart.
        $cartItem = $cart->items()->where('menu_item_id', $itemId)->first();

        if ($cartItem) {
            $cartItem->update(['quantity' => $request->quantity]);
            return response()->json(['message' => 'Cart updated']);
        }

        return response()->json(['message' => 'Item not found in cart'], 404);
    }

    public function destroy($itemId)
    {
        $user = Auth::user();
        $cart = $user->cart()->first();

        if ($cart) {
             // Removing by menu_item_id
            $cart->items()->where('menu_item_id', $itemId)->delete();
        }

        return response()->json(['message' => 'Item removed']);
    }
}
