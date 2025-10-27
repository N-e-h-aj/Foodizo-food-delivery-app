<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\User_details;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class Account extends Controller
{
    //
    public function index(Request $request)
    {
        $query =User::select('*');

        //display all data
         if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }
        $users=  $query->get();
        return view("admin.account",compact('users'));
    }
    public function create()  {
        return view('admin.create_user_form');
        
    }
    public function store(Request $request)
    {
         $request->validate([
            'name' =>'required',
            'email' => 'required | email',
            'password' => 'required | confirmed',
            'type' => 'required'
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->string('password')),
            'type' => $request->type
        ]);
        return redirect()->back()->with('success',"Data Added Successfully!!");

    }
    public function edit($id)
    {
       
        $user = User::find($id);
        // echo $user['name'];
        // print_r($user);
        // // $user = $request->user();
        // // echo $request->user();
        return view("admin.edit_user",compact('user'));

    }
    public function update($user,Request $request)
    {
        $request->validate([
            'name' =>'required',
            'email' => 'required | email',
            'type' => 'required'
        ]);
        // $user = $request->user();
        // print_r($user);
        // echo $request->input('name');
        // echo $request->input('email');
        // echo $request->input('type');
        $user_update = User::find($user);
        $user_update->name = $request->input('name');
        $user_update->email = $request->input('email');
        $user_update->type = $request->input('type');
        $user_update->save();
        return redirect('admin/account')->with('success',"Data Updated Successfully!!");

    }
    public function destroy($id)
    {
        User::destroy($id);
        // $user->delete();
        return redirect()->route("account")->with('success',"Data Deleted Successfully!!");

    }

}
