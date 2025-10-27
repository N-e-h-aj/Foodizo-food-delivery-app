<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use App\Models\Rider;
use Illuminate\Validation\Rules\Exists;

class Managedelivery extends Controller
{
    // List all riders
    public function index(Request $request)
    {
        $query = Rider::query();

        if ($request->has('status') && in_array($request->status, ['pending', 'verified', 'rejected'])) {
            $query->where('status', $request->status);
        }

        $riders = $query->orderBy('created_at', 'desc')->get();

        return view('admin.riders_index', compact('riders'));
    }
    public function store(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:riders,email',
            'phone' => 'required|string|max:20',
            'vehicle' => 'required|in:bike,car,scooter',
            'id_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'license_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'vehicle_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'shop_no' => 'nullable|string|max:255',
            'building_no' => 'nullable|string|max:255',
            'area' => 'required|string|max:255',
            'city' => 'required|string|max:255',
        ]);

        // Handle file uploads
        $idDocumentPath = $request->file('id_document')->store('riders/id_documents', 'public');
        $licenseDocumentPath = $request->file('license_document')->store('riders/license_documents', 'public');
        $vehicleDocumentPath = $request->file('vehicle_document')->store('riders/vehicle_documents', 'public');
        echo $request->user_id;
        // Create the rider record
        try {
            Rider::create([
                'user_id' => $request->input('user_id'),
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'vehicle' => $request->input('vehicle'),
                'house_name' => $request->input('shop_no'),
                'building_no/society' => $request->input('building_no'),
                'area' => $request->input('area'),
                'city' => $request->input('city'),
                'id_document' => $idDocumentPath,
                'license_document' => $licenseDocumentPath,
                'vehicle_document' => $vehicleDocumentPath,
                'status' => 'pending',        // Default status upon registration
                'availability' => 'available', // Default availability
            ]);
            return redirect()->route('riders.index')->with('message', 'Rider registered successfully! Pending verification.');
        } catch (Exception $err) {
            echo $err->getMessage();
            return redirect()->back()->withErrors('Failed to register rider. Please try again.');

        }
        // Redirect back with a success message
    }
    // Show the edit form for a rider
    public function editStatus($id)
    {
        $rider = Rider::findOrFail($id);
        return view('admin.rider_edit_status', compact('rider'));
    }
    public function create()
    {
        $users = User::all()->where('type', 'delivery'); // fetch all user IDs
        $user_id = Rider::pluck('user_id')->toArray();
        // print_r($user_id);
        $delivery = [];
        $i = 0;
        foreach ($users as $user) {
            if (!in_array($user->id, $user_id)) {
                $delivery[$i] = $user;
                $i++;
            }
        }
        return view('admin.create_rider', compact('delivery'));
    }
    public function show(string $id)
    {
        //specific form 
        $rider = Rider::find($id);

        return view('admin.one_rider', compact('rider'));
    }

    // Update rider details
    public function updateStatus(Request $request, $id)
    {

        $rider = Rider::findOrFail($id);

        // Validate status field
        $request->validate([
            'status' => 'required|in:pending,verified,rejected',
        ]);

        // Update rider status
        $rider->status = $request->status;
        $rider->save();
        return redirect()->route('riders.index')->with('message', 'Rider details updated successfully.');
    }

    // Delete a rider
    public function destroy($id)
    {
        $rider = Rider::findOrFail($id);
        $rider->delete();

        return redirect()->route('riders.index')->with('message', 'Rider deleted successfully.');
    }
    public function edit($id)
    {
        $rider = Rider::findOrFail($id);
        return view('admin.rider_edit', compact('rider'));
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
            'building_no' => 'nullable|string|max:255',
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

        return redirect()->back()->with('message', 'Rider profile updated successfully.');

    }
}
