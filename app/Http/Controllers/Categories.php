<?php

namespace App\Http\Controllers;

use App\Models\category;
use Exception;
use Illuminate\Http\Request;

class Categories extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //index page 
        $categories = category::all();

        return view('admin.disp_category', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //add page
        return view('admin.create_category');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //insertion logic
        $request->validate([
            'name' => 'required|string|max:255',
            'img' => 'required|file|mimes:jpeg,png,JPG,PNG,jpg,JPEG|max:2028'
        ], [
            // Custom error messages
            'name.required' => 'Item name is required.',
            'img.required' => 'Item image is required.',
            'img.mimes' => 'Item image must be a JPEG or PNG file.'
        ]);
        $path = "category";
        $img_path = $request->file('img')->storeAs($path, $request->file('img')->getClientOriginalName(), 'public');
        try {
            $category = category::create([
                'name' => $request->input('name'),
                'image' => $img_path,
            ]);
        } catch (Exception $e) {
            echo "Exception Found" . $e->getMessage();
        }
        $categories = category::all();

        return redirect()->back()->with('success', 'Category Inserted');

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
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit_category', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $path = "category";

        $category->name = $request->name;

        // If new image uploaded
        if ($request->hasFile('image')) {
            $img_path = $request->file('image')->storeAs($path, $request->file('image')->getClientOriginalName(), 'public');
            $category->image = $img_path;
        }

        $category->save();

        return redirect()->route('category.all')->with('success', 'Category updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        category::destroy($id);

        return redirect()->back()->with('success', 'Data Deleted Successfully');

    }
}
