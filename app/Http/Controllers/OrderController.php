<?php

namespace App\Http\Controllers;

use App\Models\Adress;
use App\Models\Cart;
use App\Models\menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\register_restaurant;
use App\Models\Rider;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Session;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private $deliveryCharge = 50;
    private $gstPer = 0.18;
    public function index(Request $request)
    {
        // Filter by order status if provided

        //get cart details
        // $orders = auth()->user()->order()->with('menu')->get();
        $orders = Order::where('user_id', Auth::id())
            ->with('orderItems.menuItem', 'delivery') // eager load order items and their menu item
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.order_index', compact('orders'));

    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //show order summery
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('menu.restaurant') // Assuming you have a relationship defined in Cart model
            ->get();
        // print_r($cartItems);
        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('message', 'Your cart is empty.');
        }
        $restaurants = $cartItems->pluck('menu.restaurant')->unique('id');

        // Step 2: Check if all restaurants are open
        foreach ($restaurants as $restaurant) {
            if (!$restaurant) {
                return redirect()->back()->with('message', 'One or more restaurant details are missing.');
            }

            // Check open time
            $now = \Carbon\Carbon::now();
            $openTime = \Carbon\Carbon::createFromTimeString($restaurant->open_time);
            $closeTime = \Carbon\Carbon::createFromTimeString($restaurant->close_time);

            if (!$now->between($openTime, $closeTime)) {
                // return redirect()->back()->with('message', "Sorry, '{$restaurant->rest_name}' is currently closed.");
            }
        }
        // Calculate subtotal price (sum of all items' price * quantity)
        $subtotal = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // Delivery charges and GST

        $gstRate = $this->gstPer; // 18%
        $gstAmount = round($subtotal * $gstRate, 2);
        $total = round($subtotal + $this->deliveryCharge + $gstAmount, 2);

        return view('user.order_checkout', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'deliveryCharge' => $this->deliveryCharge,
            'gstAmount' => $gstAmount,
            'total' => $total
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate(
            [
                'city' => [
                    'required',
                    'string',

                ],
                'state' => ['required', 'string'],
                'address' => 'required|string',
                'phone_no' => 'required|regex:/^[6-9]\d{9}$/'
            ]
            ,
            [
                'city.required' => 'The city field is required.',
                'city.string' => 'The city must be a valid text string.',
                'city.exists' => 'You can not order from this city.',

                'state.required' => 'The state field is required.',
                'state.string' => 'The state must be a valid text string.',
                'state.exists' => 'The selected state does not exist in our records.',

                'address.required' => 'The address field is required.',
                'address.string' => 'The address must be a valid text string.',

                'phone_no.required' => 'The phone number is required.',
                'phone_no.regex' => 'The phone number must be a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.'
            ]
        );

        $cart = Cart::where('user_id', Auth::id())
            ->with('menu')
            ->get();
        if ($cart->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }
        // Get the restaurant's city
        $restaurantCity = null;
        foreach ($cart as $cartItem) {
            $menu = $cartItem->menu;
            $registerRestaurant = register_restaurant::find($menu->rest_id);
            $restaurantAddress = $registerRestaurant->adress_id;


            $restaurantCityTemp = Adress::find($restaurantAddress)->city;
            \Log::info('Comparing...', [
                'restaurantCity' => $restaurantCity,
                'restaurantCityTemp' => $restaurantCityTemp,
                'normalizedCity' => trim(strtolower($restaurantCity)),
                'normalizedCityTemp' => trim(strtolower($restaurantCityTemp)),
            ]);
            if ($restaurantCity === null) {
                $restaurantCity = trim(strtolower($restaurantCityTemp));
            } elseif (trim(strtolower($restaurantCity)) !== trim(strtolower($restaurantCityTemp))) {
                return redirect()->back()->with('error', 'You cannot order from restaurants in different cities.');
            }
        }

        // Check if the user's city is the same as the restaurant's city
        if (strcasecmp(trim($request->input('city')), trim($restaurantCity)) !== 0) {
            session()->flash('error', 'You cannot order from a restaurant in a different city.');
            return redirect()->route('order.create');
        }
        DB::beginTransaction();

        try {

            $address = $request->address;
            $orderAmount = 0;
            // Create orders
            foreach ($cart as $cartItem) {
                echo $cartItem->quantity;
                $orderAmount = $orderAmount + ($cartItem->quantity * $cartItem->price);
            }
            $gstAmount = round($orderAmount * $this->gstPer, 2);
            $totalAmount = round($orderAmount + $this->deliveryCharge + $gstAmount, 2);

            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'delivery_status' => 'not_assigned',
                'delivery_address' => $address,
                'city' => $request->input('city'),
                'state' => $request->input('state'),
                'phone_no' => $request->input('phone_no')
            ]);
            $userCity = $order->city;

            $rider = Rider::where('city', 'like', $userCity)
                ->where('availability', 'available')
                ->first();

            if ($rider) {
                $order->delivery_id = $rider->id;
                $order->delivery_status = 'assigned';
                $order->save();

                // Optionally mark rider busy
                $rider->update(['availability' => 'on_delivery']);
            } else {
                throw new Exception("NO riders found", 1);

            }
            foreach ($cart as $cartItem) {
                $menu = $cartItem->menu;

                OrderItem::create([
                    'order_id' => $order->id,
                    'rest_id' => $menu->rest_id,
                    'item_id' => $menu->id,
                    'name' => $menu->name,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'total_price' => $totalAmount,
                ]);
                # code...
            }
            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('order.index')->with('message', 'Order placed messagefully.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Order placement failed: ' . $e->getMessage());
        }
    }
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'cancelled';
        $order->save();
        return redirect()->back()->with('message', 'Order Cancelled: ');

    }
}
