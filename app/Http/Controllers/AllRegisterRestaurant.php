<?php

namespace App\Http\Controllers;

use App\Models\Adress;
use App\Models\register_restaurant;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AllRegisterRestaurant extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = register_restaurant::query();

        // Apply filter if status is selected
        if ($request->has('status') && $request->status != '') {
            $query->where('verified', $request->status);
        }

        $registeredDatas = $query->get();

        return view('admin.all_register_rest', compact('registeredDatas'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all()->where('type', 'restaurant'); // fetch all user IDs
        return view('admin.register_restaurant_create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'owner_name' => 'required|string|max:255',
            'restaurant_name' => 'required|string|max:255',
            'mobile' => 'required|digits:10',
            'rest_mobile' => 'nullable|digits:10',
            'shop_name' => 'required|string|max:255',
            'tower' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'pan_no' => 'required|string|max:20',
            'fssai_no' => 'required|numeric',
            'bank' => 'required|numeric',
            'ifsc' => 'required|string|max:20',
            'pan_doc' => 'required|file|mimes:jpeg,png|max:2028',
            'fssai_doc' => 'required|file|mimes:jpeg,png|max:2028',
            'menuImage' => 'required|file|mimes:jpeg,png|max:2028',
            'profileImage' => 'required|file|mimes:jpeg,png|max:2028',
            'verified' => 'required|in:rejected,verified,pending',
            'open_time' => 'required',
            'close_time' => 'required',
        ], [
            // Custom error messages
            'owner_name.required' => 'Owner name is required.',
            'restaurant_name.required' => 'Restaurant name is required.',
            'mobile.required' => 'Primary mobile number is required.',
            'mobile.digits' => 'Mobile number must be exactly 10 digits.',
            'rest_mobile.digits' => 'Restaurant mobile number must be exactly 10 digits.',
            'shop_name.required' => 'Shop name is required.',
            'tower.required' => 'Building/Tower name is required.',
            'area.required' => 'Area is required.',
            'city.required' => 'City is required.',
            'pan_no.required' => 'PAN number is required.',
            'fssai_no.required' => 'FSSAI number is required.',
            'fssai_no.numeric' => 'FSSAI number must be numeric.',
            'bank.required' => 'Bank account number is required.',
            'bank.numeric' => 'Bank account number must be numeric.',
            'ifsc.required' => 'IFSC code is required.',
            'pan_doc.required' => 'PAN document is required.',
            'pan_doc.mimes' => 'PAN document must be a JPEG or PNG image.',
            'fssai_doc.required' => 'FSSAI document is required.',
            'fssai_doc.mimes' => 'FSSAI document must be a JPEG or PNG image.',
            'menuImage.required' => 'Menu image is required.',
            'menuImage.mimes' => 'Menu image must be a JPEG or PNG file.',
            'profileImage.required' => 'Profile image is required.',
            'profileImage.mimes' => 'Profile image must be a JPEG or PNG file.',
        ]);

        $path = "restaurant_doc/" . $request->input('restaurant_name');

        $pan_path = $request->file('pan_doc')->storeAs($path, $request->input('restaurant_name') . '_pan_doc.' . $request->file('pan_doc')->getClientOriginalExtension(), 'public');

        $menu_img = $request->file('menuImage')->storeAs($path, $request->input('restaurant_name') . '_menu_image_doc.' . $request->file('menuImage')->getClientOriginalExtension(), 'public');

        $profileimg = $request->file('profileImage')->storeAs($path, $request->input('restaurant_name') . '_profile_image_doc.' . $request->file('profileImage')->getClientOriginalExtension(), 'public');

        $fssai_path = $request->file('fssai_doc')->storeAs($path, $request->input('restaurant_name') . '_fssai_doc.' . $request->file('fssai_doc')->getClientOriginalExtension(), 'public');
        // echo $pan_path . "<br>" . $fssai_path . "<br>" . $menu_img . "<br>" . $profileimg;
        // print_r($request->all());
        try {
            $adresses = Adress::create([
                'user_id' => $request->input('user_id'),
                'shop_no' => $request->input('shop_name'),
                'building_no' => $request->input('tower'),
                'area' => $request->input('area'),
                'city' => $request->input('city')
            ]);

            if ($adresses) {
                echo "no" . $adresses->id;
                $register_rest = Register_restaurant::create([
                    'user_id' => Auth::id(),
                    'owner_name' => $request->input('owner_name'),
                    'rest_name' => $request->input('restaurant_name'),
                    'mobile_no' => $request->input('mobile'),
                    'rest_mobile_no' => $request->input('rest_mobile'),
                    'adress_id' => $adresses->id,
                    'pan_no' => $request->input('pan_no'),
                    'fssai_no' => $request->input('fssai_no'),
                    'gst_no' => $request->input('gst'),
                    'fssai_doc' => $fssai_path,
                    'pan_doc' => $pan_path,
                    'menu_img' => $menu_img,
                    'profile_img' => $profileimg,
                    'acc_no' => $request->input('bank'),
                    'ifsc_no' => $request->input('ifsc'),
                    'verified' => 'pending',
                    'open_time' => $request->input('open_time'),
                    'close_time' => $request->input('close_time')
                ]);
                if ($register_rest) {
                    return back()->with('message', 'Record Has Been Added');
                } else {
                    return back()->with('message', 'Restaurant Record Has Not Been Added');

                }
            } else {
                return back()->with('message', 'Adress Record Has Not Been Added');

            }
        } catch (Exception $err) {
            echo $err->getMessage();
        }
        return back()->with('restaurant.create')->with('message', 'Restaurant added successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //specific form 
        $registeredData = register_restaurant::find($id);
        $adress = Adress::find($registeredData->adress_id);
        return view('admin.one_register_rest', compact('registeredData', 'adress'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = User::all()->where('type', 'restaurant'); // fetch all user IDs
        
        $restaurant = register_restaurant::where('id',$id)->with('address')->first();
        // $adress = Adress::find($restaurant->adress_id);
        return view('admin.restaurants_edit', compact('restaurant','users'));

    }
    public function editStatus(string $id)
    {

        $registeredData = register_restaurant::findOrFail($id);
        return view('admin.restaurants_edit_status', compact('registeredData'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'verified' => 'required|in:verified,rejected,pending'
        ]);

        $restaurant = register_restaurant::findOrFail($id);
        $restaurant->verified = $request->verified;
        $restaurant->save();

        return redirect()->route('restaurant.index')->with('success', 'Status updated successfully.');
    }
    public function update(Request $request, $id)
    {
        try {
            // ✅ Load restaurant with address using Eloquent relationship
            $restaurant = Register_restaurant::with('address')->find($id);

            if (!$restaurant) {
                return back()->with('message', 'Restaurant not found or unauthorized.');
            }

            // ✅ Validation
            $request->validate([
                'user_id' => 'required',
                'owner_name' => 'required|string|max:255',
                'restaurant_name' => 'required|string|max:255',
                'mobile' => 'required',
                'rest_mobile' => 'nullable',
                'shop_name' => 'required|string|max:255',
                'tower' => 'required|string|max:255',
                'area' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'pan_no' => 'required|string|max:20',
                'fssai_no' => 'required|numeric',
                'bank' => 'required|numeric',
                'ifsc' => 'required|string|max:20',
                'open_time' => 'required',
                'close_time' => 'required',

                // Optional file uploads
                'pan_doc' => 'nullable|file|mimes:jpeg,png|max:2028',
                'fssai_doc' => 'nullable|file|mimes:jpeg,png|max:2028',
                'menuImage' => 'nullable|file|mimes:jpeg,png|max:2028',
                'profileImage' => 'nullable|file|mimes:jpeg,png|max:2028',
            ]);

            // File path folder
            $path = "restaurant_doc/" . $request->input('restaurant_name');

            // ✅ File Uploads (only if provided)
            if ($request->hasFile('pan_doc')) {
                $restaurant->pan_doc = $request->file('pan_doc')->storeAs(
                    $path,
                    $request->input('restaurant_name') . '_pan_doc.' . $request->file('pan_doc')->getClientOriginalExtension(),
                    'public'
                );
            }

            if ($request->hasFile('fssai_doc')) {
                $restaurant->fssai_doc = $request->file('fssai_doc')->storeAs(
                    $path,
                    $request->input('restaurant_name') . '_fssai_doc.' . $request->file('fssai_doc')->getClientOriginalExtension(),
                    'public'
                );
            }

            if ($request->hasFile('menuImage')) {
                $restaurant->menu_img = $request->file('menuImage')->storeAs(
                    $path,
                    $request->input('restaurant_name') . '_menu_image_doc.' . $request->file('menuImage')->getClientOriginalExtension(),
                    'public'
                );
            }

            if ($request->hasFile('profileImage')) {
                $restaurant->profile_img = $request->file('profileImage')->storeAs(
                    $path,
                    $request->input('restaurant_name') . '_profile_image_doc.' . $request->file('profileImage')->getClientOriginalExtension(),
                    'public'
                );
            }

            // ✅ Update restaurant fields
            $restaurant->user_id = $request->input('user_id');
            $restaurant->owner_name = $request->input('owner_name');
            $restaurant->rest_name = $request->input('restaurant_name');
            $restaurant->mobile_no = $request->input('mobile');
            $restaurant->rest_mobile_no = $request->input('rest_mobile');
            $restaurant->pan_no = $request->input('pan_no');
            $restaurant->fssai_no = $request->input('fssai_no');
            $restaurant->gst_no = $request->input('gst');
            $restaurant->acc_no = $request->input('bank');
            $restaurant->ifsc_no = $request->input('ifsc');
            $restaurant->open_time = $request->input('open_time');
            $restaurant->close_time = $request->input('close_time');

            // ✅ Update address (relation is "adress" in your DB)
            if ($restaurant->adress) {
                $restaurant->adress->update([
                    'shop_no' => $request->input('shop_name'),
                    'building_no' => $request->input('tower'),
                    'area' => $request->input('area'),
                    'city' => $request->input('city'),
                ]);
            }
            $restaurant->verified = 'pending';
            $restaurant->save();

            return back()->with('message', 'Restaurant details updated successfully.');

        } catch (Exception $e) {
            return back()->with('message', 'Error updating restaurant: ' . $e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $rest_id, string $ad_id)
    {
        //delete 
        register_restaurant::destroy($rest_id);
        Adress::destroy($ad_id);
        return redirect()->back()->with('success', "Data deleted successfully!!");

    }
}
