@extends('layouts.base')
@section('content')
<style>
 
</style>

<div class="form-panel">
    <form method="POST" action="{{ route('account.store') }}" class="modern-form">
        @csrf
        <!-- Name -->
        <h2 class="modern-title">Create Account</h2>

        <div class="input-wrapper">
            <input id="name" type="text" name="name" class="modern-input" required autofocus autocomplete="name" />
            <label for="name" class="floating-label">Name</label>
                @error('name') <span class="error-msg">{{ $message }}</span> @enderror
        
        </div>

        <!-- Email Address -->
        <div class="input-wrapper">
            <input id="email" type="email" name="email" class="modern-input" required autocomplete="on"/>
            <label for="email" class="floating-label">Email</label>
                @error('email') <span class="error-msg">{{ $message }}</span> @enderror
             </div>
             <div class="input-wrapper">
                <input type="password" id="password" name="password" class="modern-input" required />
                <label for="password" class="floating-label">Password</label>
                @error('password') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <input type="password" id="password_confirmation" name="password_confirmation" class="modern-input" required />
                <label for="password_confirmation" class="floating-label">Confirm Password</label>
                @error('password_confirmation') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

         <div class="input-wrapper">
            <select  id="type" name="type" class="modern-input">
            <option value="user">User</option>
            <option value="admin">admin</option>
            <option value="restaurant">Restaurant</option>
            <option value="delivery">Delivery boy</option>
                
        </select>
        <label for="type" class="floating-label">Select type</label>
                @error('type') <span class="error-msg">{{ $message }}</span> @enderror
            
        </div>
        <button type="submit" class="modern-submit">ADD </button>

            
    </form>
    </div>

@endsection