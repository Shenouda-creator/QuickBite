<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    /**
     * Get the tracking data for a specific order.
     */
    public function show($orderNumber)
    {
        $order = Order::with(['restaurant', 'items.menuItem', 'statusHistories'])
            ->where('order_number', $orderNumber)
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Map statuses to steps
        $statusMap = [
            'pending' => 1,
            'preparing' => 2,
            'on_way' => 3,
            'delivered' => 4,
            'cancelled' => 0
        ];

        return response()->json([
            'order' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'status_step' => $statusMap[$order->status] ?? 1,
                'created_at' => $order->created_at->format('M d, Y at h:i A'),
                'total_amount' => $order->total_amount,
                'delivery_address' => $order->delivery_address,
                'eta' => $this->calculateETA($order),
                'history' => $order->statusHistories->map(function ($history) {
                    return [
                        'status' => $history->status,
                        'time' => $history->created_at->format('h:i A'),
                        'comment' => $history->comment
                    ];
                }),
                'items' => $order->items->map(function ($item) {
                    return [
                        'name' => $item->menuItem->name,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'image' => $item->menuItem->image ? \Storage::url($item->menuItem->image) : null
                    ];
                })
            ]
        ]);
    }

    protected function calculateETA($order)
    {
        if ($order->status === 'delivered') return 'Delivered';
        if ($order->status === 'cancelled') return 'Cancelled';

        // Very simple logic: 30 mins from creation min, 45 max
        $diff = $order->created_at->diffInMinutes(now());
        $remaining = max(0, 35 - $diff);
        
        if ($remaining <= 0) return 'Arriving soon';
        
        return $remaining . '-' . ($remaining + 5) . ' min';
    }
}
