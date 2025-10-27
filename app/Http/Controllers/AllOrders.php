<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AllOrders extends Controller
{
    //
    public function index(Request $request)
    {
        // Start query
        $query = Order::with('orderItems.restaurant', 'orderItems.menuItem', 'user');

        // Filter by order status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Optional: add date filter, user filter, etc later
        $Orders = $query->latest()->get();

        return view('admin.all_orders', compact('Orders'));
    }
    
    public function show(Order $order)
    {
        // Load its items, restaurants, and menu relationships
        $order->load('orderItems.restaurant','orderItems.restaurant.address', 'orderItems.menuItem', 'user');

        return view('admin.one_order', compact('order'));
    }
    public function destroy(Order $order)
    {
        if ($order->status === 'pending') {
            $order->update(['status' => 'cancelled']);
            return redirect()->back()->with('success', 'Order has been cancelled successfully.');
        }

        return redirect()->back()->with('success', 'Only pending orders can be cancelled.');
    }
    public function updateStatus(Request $request, Order $order)
    {
        $data = [];

        if ($request->has('status')) {
            $data['status'] = $request->status;
        }

        if ($request->has('payment_status')) {
            $data['payment_status'] = $request->payment_status;
        }

        if ($request->has('delivery_status')) {
            $data['delivery_status'] = $request->delivery_status;
        }

        $order->update($data);

        return back()->with('success', 'Order updated successfully.');
    }
}
