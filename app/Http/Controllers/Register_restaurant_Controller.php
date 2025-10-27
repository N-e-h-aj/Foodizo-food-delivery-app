<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Auth;
use App\Models\Adress;
use App\Models\Register_restaurant;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\Console\Input\Input;

class Register_restaurant_Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $registeredData = Register_restaurant::where('user_id', Auth::id())->with('address')->first();

        if ($registeredData) {
            if ($registeredData->verified === 'verified') {
                $menusCount = \App\Models\menu::where('user_id', Auth::id())->count();

                $ordersQuery = Order::whereHas('orderItems', function ($query) use ($registeredData) {
                    $query->where('rest_id', $registeredData->id);
                })
                    ->with('orderItems.menuItem') // eager load menus
                    ->orderBy('created_at', 'desc');
                $activeOrders = (clone $ordersQuery)->where('status', ['pending', 'cancelled', 'confirmed', 'preparing', 'out_for_delivery'])->count();
                $completedOrders = (clone $ordersQuery)->where('status', 'completed')->count();
                $recentOrders = $ordersQuery->take(10)->get(); // optionally limit to 10 recent orders

                // Return the dashboard view
                return view('restaurant.dashboard', compact(
                    'menusCount',
                    'activeOrders',
                    'completedOrders',
                    'recentOrders'
                ));
            } else {
                return view('restaurant.register_restaurant_detail', compact('registeredData'));
            }

        } else {
            return view('restaurant.register_restaurant_form');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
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
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i',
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
        try {
            $path = "restaurant_doc/" . $request->input('restaurant_name');

            $pan_path = $request->file('pan_doc')->storeAs($path, $request->input('restaurant_name') . '_pan_doc.' . $request->file('pan_doc')->getClientOriginalExtension(), 'public');

            $menu_img = $request->file('menuImage')->storeAs($path, $request->input('restaurant_name') . '_menu_image_doc.' . $request->file('menuImage')->getClientOriginalExtension(), 'public');

            $profileimg = $request->file('profileImage')->storeAs($path, $request->input('restaurant_name') . '_profile_image_doc.' . $request->file('profileImage')->getClientOriginalExtension(), 'public');

            $fssai_path = $request->file('fssai_doc')->storeAs($path, $request->input('restaurant_name') . '_fssai_doc.' . $request->file('fssai_doc')->getClientOriginalExtension(), 'public');
            // echo $pan_path . "<br>" . $fssai_path . "<br>" . $menu_img . "<br>" . $profileimg;
            // print_r($request->all());
            $adresses = Adress::create([
                'user_id' => Auth::id(),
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
                    'open_time' => $request->input('open_time'),
                    'close_time' => $request->input('close_time'),
                    'verified' => 'pending'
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
        // Find the restaurant by ID and ensure it belongs to the logged-in user
        $restaurant = register_restaurant::find($id)->where('user_id', Auth::id())->with('address')->first();

        if (!$restaurant) {
            return redirect()->route('restaurant.dashboard')->with('message', 'Restaurant not found or access denied.');
        }

        // Check if the verified is 'rejected'
        if ($restaurant->verified !== 'rejected') {
            return redirect()->route('restaurant.dashboard')->with('message', 'You can only edit your application if it was rejected.');
        }

        // Retrieve the address record if needed

        return view('restaurant.register_restaurant_edit', compact('restaurant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Find the existing record
            // $restaurant = Register_restaurant::where('user_id', Auth::id());

            $restaurant = Register_restaurant::where('id', $id)
                ->where('user_id', Auth::id()) // Ensure the logged-in user owns the record
                ->where('verified', 'rejected') // Only allow editing if verified is 'rejected'
                ->first();

            if (!$restaurant) {
                return back()->with('message', 'You cannot edit this record.');
            }

            $request->validate([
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

                'pan_doc' => 'nullable|file|mimes:jpeg,png|max:2028',
                'fssai_doc' => 'nullable|file|mimes:jpeg,png|max:2028',
                'menuImage' => 'nullable|file|mimes:jpeg,png|max:2028',
                'profileImage' => 'nullable|file|mimes:jpeg,png|max:2028',
            ]);

            $path = "restaurant_doc/" . $request->input('restaurant_name');

            // Handle file uploads only if new files are provided
            if ($request->hasFile('pan_doc')) {
                $pan_path = $request->file('pan_doc')->storeAs($path, $request->input('restaurant_name') . '_pan_doc.' . $request->file('pan_doc')->getClientOriginalExtension(), 'public');
                $restaurant->pan_doc = $pan_path;
            }

            if ($request->hasFile('fssai_doc')) {
                $fssai_path = $request->file('fssai_doc')->storeAs($path, $request->input('restaurant_name') . '_fssai_doc.' . $request->file('fssai_doc')->getClientOriginalExtension(), 'public');
                $restaurant->fssai_doc = $fssai_path;
            }

            if ($request->hasFile('menuImage')) {
                $menu_img = $request->file('menuImage')->storeAs($path, $request->input('restaurant_name') . '_menu_image_doc.' . $request->file('menuImage')->getClientOriginalExtension(), 'public');
                $restaurant->menu_img = $menu_img;
            }

            if ($request->hasFile('profileImage')) {
                $profileimg = $request->file('profileImage')->storeAs($path, $request->input('restaurant_name') . '_profile_image_doc.' . $request->file('profileImage')->getClientOriginalExtension(), 'public');
                $restaurant->profile_img = $profileimg;
            }

            // Update other fields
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

            // Update address details
            $address = $restaurant->adress;
            if ($address) {
                $address->shop_no = $request->input('shop_name');
                $address->building_no = $request->input('tower');
                $address->area = $request->input('area');
                $address->city = $request->input('city');
                $address->save();
            }

            // After editing, set verified back to pending
            $restaurant->verified = 'pending';
            $restaurant->save();

            // return back()->with('message', 'Your restaurant details have been updated and resubmitted.');
            return redirect()->route('restaurant.dashboard')->with('message', 'Your Form Has Been Resubmited');

        } catch (Exception $e) {
            return back()->with('message', 'An error occurred: ' . $e->getMessage());
        }
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
