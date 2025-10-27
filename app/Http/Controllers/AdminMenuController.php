<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\menu;
use App\Models\register_restaurant;
use App\Models\User;
use Carbon\Traits\ToStringFormat;
use Exception;
use Illuminate\Http\Request;

class AdminMenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = menu::with(['user', 'restaurant', 'category'])->get();
        return view('admin.menu_items_index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $registers = register_restaurant::where('verified', '=', 'verified')->get();
        $categories = category::all();
        return view('admin.menu_items_create', compact('registers', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:register_restaurants,id',
            'category_id' => 'exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'cuisine' => 'required|in:south-indian,american,italian,chinese,punjabi,rajasthani,kashmiri,gujarati,maharashtrian,other',
            'course' => 'required|in:starters,curries,breads,salad,rice,drinks,other',
            'price' => 'required|integer|min:0',
            'img' => 'required|file|mimes:jpeg,png|max:2028',
            'avail' => 'required',
            'veg' => 'required',
        ], [
            // Custom error messages
            'name.required' => 'Item name is required.',
            'description.required' => 'Description name is required.',
            'price.required' => 'Price is required.',
            'price.integer' => 'Price must be numeric.',
            'img.required' => 'Item image is required.',
            'img.mimes' => 'Item image must be a JPEG or PNG file.',
            'veg.required' => 'Select this field.',
            'avail.required' => 'Select this field.'
        ]);
        $user = register_restaurant::where('id', '=', $request->input('restaurant_id'))->first(['user_id', 'rest_name']);
        try {
            $path = "menu/" . $user->rest_name;
            $img_path = $request->file('img')->storeAs($path, $user->rest_name . $request->file('img')->getClientOriginalName(), 'public');
            $menu = menu::create([
                'rest_id' => $request->restaurant_id,
                'user_id' => $user->user_id,
                'category_id' => $request->input('category_id'),
                'name' => $request->input('name'),
                'cuisine' => $request->input('cuisine'),
                'course' => $request->input('course'),
                'price' => $request->input('price'),
                'description' => $request->input('description'),
                'image_url' => $img_path,
                'is_veg' => $request->input('veg'),
                'is_available' => $request->input('avail')
            ]);
        } catch (Exception $e) {
            echo "Exception Found" . $e->getMessage();
        }
        return redirect()->route('menu_item.index')
            ->with('success', 'Menu item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(menu $menu)
    {
        return view('admin.menu_items.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $registers = register_restaurant::where('verified', 'verified')->get();
        $categories = category::all();
        $menu = menu::find($id);
        // print_r($menu);
        return view('admin.menu_item_edit', compact('menu', 'registers', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:register_restaurants,id',
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'cuisine' => 'required|in:south-indian,american,italian,chinese,punjabi,rajasthani,kashmiri,gujarati,maharashtrian,other',
            'course' => 'required|in:starters,curries,breads,salad,rice,drinks,other',
            'price' => 'required|integer|min:0',
            'img' => 'file|mimes:jpeg,png,jpg,JPG,JPEG,PNG',
            'avail' => 'required',
            'veg' => 'required',
        ], [
            // Custom error messages
            'name.required' => 'Item name is required.',
            'description.required' => 'Description name is required.',
            'price.required' => 'Price is required.',
            'price.integer' => 'Price must be numeric.',
            'img.required' => 'Item image is required.',
            'img.mimes' => 'Item image must be a JPEG or PNG  or JPG file.',
            'veg.required' => 'Select this field.',
            'avail.required' => 'Select this field.'
        ]);
        try {
            // rest data
            $user = register_restaurant::where('id', '=', $request->input('restaurant_id'))->first(['user_id', 'rest_name']);
            echo $user->user_id;

            $menu = menu::find($id);
            $menu->user_id = $user->user_id;
            $menu->rest_id = $request->input('restaurant_id');
            $menu->name = $request->input('name');
            $menu->price = $request->input('price');
            $menu->cuisine = $request->input('cuisine');
            $menu->course = $request->input('course');
            $menu->description = $request->input('description');
            $menu->category_id = $request->input('category_id');
            $menu->is_veg = $request->input('veg');
            $menu->is_available = $request->input('avail');
            if ($request->hasFile('img')) {
                $path = "menu/" . $user->rest_name;
                $img_path = $request->file('img')->storeAs($path, $user->rest_name . $request->file('img')->getClientOriginalName(), 'public');
                $menu->image_url = $img_path;
            }
            $menu->save();

            $menu->save();

        } catch (Exception $e) {
            echo "Exception Found" . $e->getMessage();
        }

        //  $menu->update($validated);

        return redirect()->route('menu_item.index')
            ->with('success', 'Menu item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(menu $menu)
    {
        $menu->delete();

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}