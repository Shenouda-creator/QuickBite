<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\Notification;

class OrderController extends Controller
{
    /**
     * Show the checkout page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function checkout()
    {
        return view('cart.checkout');
    }

    /**
     * Show the order tracking page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function track()
    {
        return view('orders.track');
    }

    /**
     * Store a newly created order in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'street_address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip_code' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'payment_method' => 'required|string|in:card,paypal,cash',
            'special_instructions' => 'nullable|string',
        ]);

        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $cart = $user->cart()->with('items.menuItem')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty'], 400);
        }

        try {
            return \DB::transaction(function () use ($request, $user, $cart) {
                $subtotal = $cart->items->sum(function ($item) {
                    return $item->menuItem->price * $item->quantity;
                });
                
                // Simplified tax and delivery fee logic
                $deliveryFee = 2.99;
                $taxRate = 0.10;
                $tax = $subtotal * $taxRate;
                $totalAmount = $subtotal + $deliveryFee + $tax;

                $address = sprintf(
                    "%s %s, %s, %s, %s, %s. Phone: %s",
                    $request->first_name,
                    $request->last_name,
                    $request->street_address,
                    $request->city,
                    $request->state,
                    $request->zip_code,
                    $request->phone
                );

                // Get restaurant_id from the first item
                $restaurantId = $cart->items->first()->menuItem->restaurant_id;

                $orderNumber = 'QB' . strtoupper(base_convert($user->id + time(), 10, 36));

                $order = \App\Models\Order::create([
                    'user_id' => $user->id,
                    'restaurant_id' => $restaurantId,
                    'order_number' => $orderNumber,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'payment_method' => $request->payment_method,
                    'delivery_address' => $address,
                    'special_instructions' => $request->special_instructions,
                ]);

                // Log initial status
                $order->statusHistories()->create([
                    'status' => 'pending',
                    'comment' => 'Order placed successfully'
                ]);

                foreach ($cart->items as $item) {
                    $order->items()->create([
                        'menu_item_id' => $item->menu_item_id,
                        'quantity' => $item->quantity,
                        'price' => $item->menuItem->price,
                    ]);
                }

                // Notify all admin users
                $admins = User::where('role', 'admin')->get();
                Notification::send($admins, new NewOrderNotification($order));

                // Clear the cart
                $cart->items()->delete();
                $cart->delete();

                return response()->json([
                    'message' => 'Order placed successfully',
                    'order_id' => $order->id,
                    'order_number' => $orderNumber
                ]);
            });
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to place order: ' . $e->getMessage()], 500);
        }
    }
}
