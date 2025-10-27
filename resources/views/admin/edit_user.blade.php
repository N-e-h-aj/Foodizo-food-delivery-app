@extends('layouts.base')
@section('content')
<div class="form-panel">
    <form method="POST" action="{{ route('account.update',$user->id) }}" class="modern-form">
        @csrf
        @method('patch')
        <!-- Name -->
        <h2 class="modern-title">Edit Account</h2>

        <div class="input-wrapper">
            <input id="name" type="text" name="name" class="modern-input" value="{{ $user->name }}" required autofocus autocomplete="name" />
            <label for="name" class="floating-label">Name</label>
                @error('name') <span class="error-msg">{{ $message }}</span> @enderror
        
        </div>

        <!-- Email Address -->
        <div class="input-wrapper">
            <input id="email" type="email" name="email" class="modern-input" value="{{ $user->email }}" required autocomplete="on"/>
            <label for="email" class="floating-label">Email</label>
                @error('email') <span class="error-msg">{{ $message }}</span> @enderror
             </div>
         <div class="input-wrapper">
            <select  id="type" name="type" class="modern-input">
            <option value="user" {{ $user->type == "user"?"selected":"" }}>User</option>
            <option value="admin" {{ $user->type == "admin"?"selected":"" }}>admin</option>
            <option value="restaurant" {{$user->type == "restaurant"?"selected":""}}>Restaurant</option>
            <option value="delivery" {{ $user->type == "delivery"?"selected":"" }}>Delivery boy</option>
                
        </select>
        <label for="type" class="floating-label">Select type</label>
                @error('type') <span class="error-msg">{{ $message }}</span> @enderror
            
        </div>
        <button type="submit" class="modern-submit">Update </button>

            
    </form>
    </div>
@endsection