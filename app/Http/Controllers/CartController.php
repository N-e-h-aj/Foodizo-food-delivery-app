<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\menu;
use Auth;
use Exception;
use Illuminate\Http\Request;
use Stringable;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart()->with('menu')->get();

        // $menu = menu::where('id','all',$cart->menu_id);
        return view('user.cart', compact('cart'));
    }
    public function create($id)
    {
        $menu = Menu::findOrFail($id);
        return view('user.add_cart', compact('menu'));
    }
    public function store(Request $request, string $id)
    {
        // echo $menu->getAttributes();
        $menu = Menu::findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        try {
            $user_id = Auth::id();
            // Check if the item is already in the cart for this user
            $cartItem = Cart::where('user_id', $user_id)
                ->where('menu_id', $menu->id)
                ->first();

            if ($cartItem) {
                // If exists, update quantity and total price
                $cartItem->quantity += $request->quantity;
                $cartItem->save();
            } else {
                // If not exists, create new cart item
                Cart::create([
                    'user_id' => $user_id,
                    'menu_id' => $menu->id,
                    'quantity' => $request->quantity,
                    'price' => $menu->price
                ]);
            }

            return redirect()->route('cart.index')->with('success', 'Item added to cart!');
        } catch (Exception $e) {
            return redirect()->back()->with('success', 'Item is not added!');

        }
    }
    public function update(Request $request, $id)
    {
        // Validate the input
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $cartItem = Cart::findOrFail($id);

            // Ensure the logged-in user owns this cart item
            if ($cartItem->user_id != auth()->id()) {
                return redirect()->route('cart.index')->with('error', 'Unauthorized action.');
            }

            // Update the quantity and price
            $cartItem->quantity = $request->quantity;
            $cartItem->price = $cartItem->menu->price;
            $cartItem->save();

            return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
        } catch (Exception $e) {
            return redirect()->route('cart.index')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return redirect()->back()->with('success', 'Item removed!');
    }
}
