<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\register_restaurant;
use App\Models\Rider;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Str;

class restOrder extends Controller
{
    //
    public function view(Request $request)
    {
        $restaurantId = auth()->id();
        $restId = register_restaurant::where('user_id', $restaurantId)->pluck('id')->first();
        $query = Order::whereHas(
            'orderItems',
            fn($q) =>
            $q->where('rest_id', $restId)
        )
            ->with(['orderItems' => fn($q) => $q->where('rest_id', $restId)])
            ;
            // Filter by order status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $Orders = $query->orderByDesc('id')->get();
        return view('restaurant.order', compact('Orders'));

    }
    public function json()
    {
        $restaurantId = auth()->id();
        $restIid = register_restaurant::where('user_id', $restaurantId)->pluck('id')->first();
        // or fetch restaurant ID
        $count = Order::whereHas('orderItems', fn($q) => $q->where('rest_id', $restIid))
            ->where('status', 'pending')
            ->count();
        return response()->json(['newOrdersCount' => $count]);
    }
    public function accept($id)
    {
        $restaurantId = auth()->id();
        $restId = register_restaurant::where('user_id', $restaurantId)->pluck('id')->first();

        $order = Order::findOrFail($id);
        $order->status = 'confirmed';

        if ($order->delivery_status == "not_assigned") {
            $orders = Order::whereHas(
                'orderItems',
                fn($q) =>
                $q->where('rest_id', $restId)
            )
                ->where('delivery_status', 'not_assigned')
                ->with(['orderItems' => fn($q) => $q->where('rest_id', $restId)])
                ->get();

        }


        $rider = Rider::where('city', 'in', $order->city)->where('availability', 'available')->first();
        return redirect()->back()->with('success', 'Order Accepted: ');

    }
    public function updateStatus(Request $request, Order $order)
    {
        if (in_array($order->status, ['cancelled', 'completed'])) {
            return back()->with('error', 'This order cannot be updated anymore.');
        }
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,out_for_delivery,completed,cancelled',
        ]);

        DB::transaction(function () use ($order, $validated) {

            // Update the order’s status
            $order->update(['status' => $validated['status']]);
            //  echo "hello";
            if ($validated['status'] === 'preparing') {

                // print_r($rider); 
                // Check if rider is not already assigned
                if ($order->delivery_status === 'not_assigned' || !$order->delivery_id) {

                    // Find a free rider in same city as user
                    $userCity = $order->city;
                    
                    $rider = Rider::whereRaw('LOWER(city) = ?', [Str::lower($userCity)])
                        ->where('availability', 'available')
                        ->first();
                       
                    if ($rider) {
                        $order->delivery_id = $rider->id;
                        $order->delivery_status = 'assigned';
                        $order->save();


                        $rider->update(['availability' => 'on_delivery']);

                    } else {

                        // No rider available
                        throw new \Exception("No rider available in this city kindly cancel this order or try to change status after some time!");
                    }
                }
            }
        });


        return back()->with('success', 'Order status updated successfully!');
    }
    public function viewOne(Order $order)
    {
       $order->load('orderItems.restaurant', 'orderItems.menuItem', 'user');
        // return view('deliveries_show', compact('order'));
                return view('restaurant.order_view', compact('order'));

    }
}
