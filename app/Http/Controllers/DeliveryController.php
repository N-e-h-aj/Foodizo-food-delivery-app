<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rider;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class DeliveryController extends Controller
{
    //
    public function index(Request $request)
    {
        $userId = Auth::id();
        $delivery_id = Rider::where('user_id', $userId)->pluck('id');

        $query = Order::with('orderItems.restaurant', 'orderItems.menuItem', 'user')->where('delivery_id', $delivery_id);

        // Filter by order status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Optional: add date filter, user filter, etc later
        $Orders = $query->latest()->get();

        return view('deliveries_index', compact('Orders'));
    }
    public function show(Order $order)
    {
        $order->load('orderItems.restaurant','orderItems.restaurant.address', 'orderItems.menuItem', 'user');
        return view('deliveries_show', compact('order'));
    }
    public function updateStatus(Order $order, Request $request)
    {

        $delivery_status = $request->input('delivery_status');
        $order->delivery_status = $delivery_status;
        $order->status = "out_for_delivery";
        $order->save();
        $order->load('orderItems.restaurant', 'orderItems.menuItem', 'user');
        return redirect()->route('deliveries.show', compact('order'))
            ->with('success', 'Delivery status updated.');
    }

    public function generateOTP(Order $order, Request $request)
    {
        $user = User::where('id',$order->user_id)->first();
        echo $user;
        // Generate a 6-digit numeric OTP
        $otp = rand(100000, 999999);
        $order->otp = $otp;
        $order->save();
        Mail::raw("This is Your OTP For Delivery Kindly Give this to delivery Boy.\nYour OTP is: $otp", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Confirm Delivery');
        });
        $order->load('orderItems.restaurant', 'orderItems.menuItem', 'user');

        return redirect()->route('deliveries.show', ['order' => $order->id])
            ->with('success', "OTP Sent To Customer");
    }
    public function verifyOTP(Order $order, Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $inputOTP = $request->input('otp');

        if ($order->otp && $inputOTP == $order->otp) {
            // OTP matches — mark as delivered
            $rider = Rider::where('id',$order->delivery_id)->update(['availability' =>'available']);
            
            $order->delivery_status = 'delivered';
            $order->status = 'completed'; // make sure valid enum
            $order->payment_status = 'paid'; // make sure valid enum
            $order->save();
            $userId = $order->user_id;
            $delivery = Rider::where('user_id', $userId)->update(["availability" => "available"]);

            return redirect()->route('deliveries.show', ['order' => $order->id])
                ->with('success', 'OTP verified successfully. Delivery completed.');
        }

        // OTP does not match
        return redirect()->route('deliveries.show', ['order' => $order->id])
            ->with('error', 'Invalid OTP. Please try again.');
    }
    public function cancel(Request $request,Order $order)
    {

        $order->status = 'cancelled'; 
        $order->save();
        return redirect()->route('deliveries.show', ['order' => $order->id])
            ->with('error', 'Order Cancelled');
    
    }

}