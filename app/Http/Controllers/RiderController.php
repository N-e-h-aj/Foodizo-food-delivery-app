<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Rider;
use Illuminate\Support\Facades\Auth;

class RiderController extends Controller
{
    // Show the registration form or already registered view
    public function create()
    {
        $userId = Auth::id();
        // echo $userId;
        // Check if the user already has a rider profile
        $riderExists = Rider::where('user_id', $userId)->exists();

        if ($riderExists) {
            $rider = Rider::where('user_id', $userId)->first();

            // If exists, show a page indicating already registered
            if ($rider->status == "pending" || $rider->status == "rejected") {
                return view('delivery.already_registered', compact('rider'));
            } else {
                $user = Auth::id();
                $delivery = Rider::where('user_id', $user)->first();
                $activeDeliveries = Order::where('delivery_id', $delivery->id)
                    ->where('delivery_status', '!=', 'delivered')
                    ->count();

                $completedToday = Order::where('delivery_id', $delivery->id)
                    ->where('delivery_status', 'delivered')
                    ->count();

                $recentDeliveries = Order::with(['user', 'orderItems.menuItems'])
                    ->where('delivery_id', $delivery->id)
                    ->orderByDesc('updated_at')
                    ->take(5)
                    ->get();

                return view('delivery.dashboard', compact(
                    'activeDeliveries',
                    'completedToday',
                    'recentDeliveries',
                    'delivery'
                ));
            }
        }
        // Otherwise, show the registration form
        return view('delivery.register');
    }
    // Store the new rider information
    public function store(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:riders,email',
            'phone' => 'required|string|max:20',
            'vehicle' => 'required|in:bike,car,scooter',
            'id_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'license_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'vehicle_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'shop_no' => 'nullable|string|max:255',
            'building_no' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
        ]);

        // Handle file uploads
        $idDocumentPath = $request->file('id_document')->store('riders/id_documents', 'public');
        $licenseDocumentPath = $request->file('license_document')->store('riders/license_documents', 'public');
        $vehicleDocumentPath = $request->file('vehicle_document')->store('riders/vehicle_documents', 'public');

        // Create the rider record
        Rider::create([
            'user_id' => Auth::id(),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'vehicle' => $request->input('vehicle'),
            'house_name' => $request->input('shop_no'),
            'buildin_name/society' => $request->input('building_no'),
            'area' => $request->input('area'),
            'city' => $request->input('city'),
            'id_document' => $idDocumentPath,
            'license_document' => $licenseDocumentPath,
            'vehicle_document' => $vehicleDocumentPath,
            'status' => 'pending',        // Default status upon registration
            'availability' => 'available', // Default availability
        ]);

        // Redirect back with a success message
        return redirect()->route('delivery.dashboard')->with('message', 'Rider registered successfully! Pending verification.');
    }
    public function edit()
    {
        $userId = auth()->id();

        $rider = Rider::where('user_id', $userId)->first();

        if (!$rider) {
            // Rider not found, maybe redirect or show an error
            return redirect()->route('delivery.dashboard')->with('message', 'No rider profile found.');
        }

        if ($rider->status !== 'rejected') {
            // Only allow editing if status is rejected
            return redirect()->route('delivery.dashboard')->with('message', 'You can edit only if your profile is rejected.');
        }

        // Show the edit form with rider's data
        return view('delivery.register_edit', compact('rider'));
    }
    public function update(Request $request, $id)
    {
        $rider = Rider::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:riders,email,' . $rider->id,
            'phone' => 'required|string|max:20',
            'vehicle' => 'required|in:bike,car,scooter',
            'shop_no' => 'required|string|max:255',
            'building_no' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'id_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'license_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'vehicle_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        // Update basic fields
        $rider->name = $request->name;
        $rider->email = $request->email;
        $rider->phone = $request->phone;
        $rider->vehicle = $request->vehicle;
        $rider->house_name = $request->shop_no;
        $rider['building_name/society'] = $request->building_no;
        $rider->area = $request->area;
        $rider->city = $request->city;
        $rider->status = "pending";

        // Handle file uploads if present
        if ($request->hasFile('id_document')) {
            $path = $request->file('id_document')->store('riders/id_documents', 'public');
            $rider->id_document = $path;
        }

        if ($request->hasFile('license_document')) {
            $path = $request->file('license_document')->store('riders/license_documents', 'public');
            $rider->license_document = $path;
        }

        if ($request->hasFile('vehicle_document')) {
            $path = $request->file('vehicle_document')->store('riders/vehicle_documents', 'public');
            $rider->vehicle_document = $path;
        }


        $rider->save();

        return redirect()->route('delivery.dashboard')->with('message', 'Rider profile updated successfully.');
    }

    public function toggleStatus(Request $request)
    {
       $user = Auth::id();
    $delivery = Rider::where('user_id', $user)->first();

    if ($delivery) {
        $delivery->availability = $request->has('is_online') ? 'available' : 'offline';
        $delivery->save();
    }

    return back();
    }
}
