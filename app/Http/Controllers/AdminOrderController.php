<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = \App\Models\Order::with(['user', 'restaurant'])->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = \App\Models\Order::with(['user', 'restaurant', 'items.menuItem'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = \App\Models\Order::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,preparing,on_way,delivered,cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        // Log status change
        $order->statusHistories()->create([
            'status' => $request->status,
            'changed_by' => auth()->id(),
            'comment' => 'Status updated by admin: ' . ($request->comment ?? 'No comment')
        ]);

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
    }
}
