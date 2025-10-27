<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\register_restaurant;
use Exception;
use Illuminate\Http\Request;
use \App\Models\menu;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        //Add Menu Page
        $menu_items = menu::where('user_id', "=", Auth::id())->get();
        return view('restaurant.menu_disp', compact('menu_items'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = category::all();
        //insertion page
        return view('restaurant.menu_create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // from 'restaurant.menu_create' file;

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|integer',
            'cuisine' => 'required|in:south-indian,american,italian,chinese,punjabi,rajasthani,kashmiri,gujarati,maharashtrian,other',
            'course' => 'required|in:starters,curries,breads,salad,rice,drinks,other',
            'category_id' => 'exists:categories,id',
            'img' => 'required|file|mimes:jpeg,png|max:2028',
            'veg' => 'required',
            'avail' => 'required'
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
        //user id
        $user_id = Auth::id();
        // rest data
        $rest_data = register_restaurant::where('user_id', '=', Auth::id())->get(['id', 'rest_name']);
        $rest_id = $rest_data[0]->id;
        $rest_name = $rest_data[0]->rest_name;
        $path = "menu/" . $rest_name . "/";
        $img_path = $request->file('img')->storeAs($path, $rest_name . $request->file('img')->getClientOriginalName(), 'public');
        try {
            $menu = menu::create([
                'rest_id' => $rest_id,
                'user_id' => $user_id,
                'name' => $request->input('name'),
                'cuisine' => $request->input('cuisine'),
                'course' => $request->input('course'),
                'price' => $request->input('price'),
                'category_id' => $request->input('category_id'),
                'description' => $request->input('description'),
                'image_url' => $img_path,
                'is_veg' => $request->input('veg'),
                'is_available' => $request->input('avail')
            ]);
        } catch (Exception $e) {
            echo "Exception Found" . $e->getMessage();
        }
        // return view('restaurant.menu_create');
        $menu_items = menu::where('user_id', "=", Auth::id())->get();
        return view('restaurant.menu_disp', compact('menu_items'))->with('Success', "New Item Added");


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categories = category::all();
        $menu_item = menu::find($id);
        return view('restaurant.menu_edit', compact('menu_item', 'categories'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|integer',
            'img' => 'nullable|file|mimes:jpeg,png|max:2028',
            'cuisine' => 'required|in:south-indian,american,italian,chinese,punjabi,rajasthani,kashmiri,gujarati,maharashtrian,other',
            'course' => 'required|in:starters,curries,breads,salad,rice,drinks,other',
            'category_id' => 'exists:categories,id',
            'veg' => 'required',
            'avail' => 'required'
        ], [
            // Custom error messages
            'name.required' => 'Item name is required.',
            'description.required' => 'Description name is required.',
            'price.required' => 'Price is required.',
            'price.integer' => 'Price must be numeric.',
            'img.mimes' => 'Item image must be a JPEG or PNG file.',
            'veg.required' => 'Select this field.',
            'avail.required' => 'Select this field.'
        ]);
        try {
            // rest data
            $rest_data = register_restaurant::where('user_id', '=', Auth::id())->get(['id', 'rest_name']);
            $rest_name = $rest_data[0]->rest_name;


            $menu = menu::find($id);
            $menu->name = $request->input('name');
            $menu->price = $request->input('price');
            $menu->cuisine = $request->input('cuisine');
            $menu->course = $request->input('course');
            $menu->category_id = $request->input('category_id');
            $menu->description = $request->input('description');
            $menu->is_veg = $request->input('veg');
            $menu->is_available = $request->input('avail');
            if ($request->hasFile('img')) {
                $path = "menu/" . $rest_name . "/";
                $img_path = $request->file('img')->storeAs($path, $rest_name . $request->file('img')->getClientOriginalName(), 'public');
                $menu->image_url = $img_path;

            }
            $menu->save();

        } catch (Exception $e) {
            echo "Exception Found" . $e->getMessage();
        }
        $menu_items = menu::where('user_id', "=", Auth::id())->get();

        return view('restaurant.menu_disp', compact('menu_items'))->with('Success', 'Item Updated Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //delete this
        menu::destroy($id);
        $menu_items = menu::where('user_id', "=", Auth::id())->get();
        return view('restaurant.menu_disp', compact('menu_items'))->with('Success', 'Item Deleted Successfully');

    }
}
