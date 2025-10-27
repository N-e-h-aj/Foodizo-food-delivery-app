<?php

namespace App\Http\Controllers;

use App\Models\register_restaurant;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class search extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $type = $request->input('type', 'restaurant'); // default = restaurant
        $city = $request->cookie('user_city');

        if (!$query) {
            return response()->json([]);
        }

        switch ($type) {
            case 'menu':
                $results = Menu::where('name', 'LIKE', "%$query%")
                    ->take(10)
                    ->get(['id', 'name']);
                break;

            case 'category':
                $results = Category::where('name', 'LIKE', "%$query%")
                    ->take(10)
                    ->get(['id', 'name']);
                break;

            case 'restaurant':
            default:
                $results = register_restaurant::where('verified','verified')->with('address', function ($q) use ($city) {
                    $q->where('city', $city);
                })
                    ->where('rest_name', 'LIKE', "%$query%")
                    ->take(10)
                    ->get(['id', 'rest_name as name']);
                break;

        }

        return response()->json($results);
    }
  public function location(Request $request)
{
    $city = $request->cookie('user_city', 'Vapi'); // default city

    if (Auth::check() && Auth::user()->type === 'user') {
        // Redirect user to their dashboard route (URL changes)
        return redirect()->route('user.dashboard');
    }

    // For visitor (or other types), return the visitor dashboard view
    $categories = Category::all();
    $restaurants = register_restaurant::where('verified','verified')->with(['address'])
        ->whereHas('address', function ($query) use ($city) {
            $query->where('city', $city);
        })->get();

    return view('dashboard', compact('categories', 'restaurants'));
}

public function setCity(Request $request)
{
    $city = $request->input('city');

    $cookie = cookie('user_city', $city, 60 * 24 * 30); // 30 days

    return redirect()->route('location')->withCookie($cookie);
}

    
    public function cat_view(Request $request)
    {
        if ($request->has('cat')) {
            $cat_id = $request->get('cat');
            $menus = Menu::with(['restaurant', 'category', 'restaurant.address'])
                ->whereHas('category', function ($query) use ($cat_id) {
                    $query->where('id', $cat_id);
                })
                ->get();
        }
        return view('cat_view', compact('menus'));
    }
    public function setView(Request $request)
    {
        $query = $request->input('q');
        $type = $request->input('type', 'restaurant'); // default = restaurant
        $city = $request->cookie('user_city', 'Vapi');

        if (!$query) {
            return response()->json([]);
        }

        switch ($type) {
            case 'menu':
                $results = Menu::where('name', 'LIKE', "%$query%")
                    ->take(10)
                    ->get();
                break;

            case 'category':
                $results = Menu::with('category')
                    ->whereHas('category', function ($q) use ($query) {
                        $q->where('name', 'LIKE', "%$query%");
                    })
                    ->take(10)
                    ->get();
                break;

            case 'restaurant':
            default:
                $results = register_restaurant::where('verified','verified')
                    ->where('rest_name', 'LIKE', "%$query%")->with('address')
                    ->take(10)
                    ->get();
                    // dd($results);
                break;
        }

        return view('SearchView', [
            'results' => $results,
            'type' => $type
        ]);
    }
    public function viewMenu(Request $request)
    {
        $id = $request->get('id');
        $menus = Menu::with('restaurant')->whereHas('restaurant', function ($q) use ($id) {
            $q->where('id', $id); })->get();
        $restaurant = register_restaurant::where('id',$id)->with('address')->get()->toArray();
    //    dd($restaurant);
        return view('menu_items', compact('menus','restaurant'));
    }
}