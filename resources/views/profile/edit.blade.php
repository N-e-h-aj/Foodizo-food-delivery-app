@extends('layouts.base')
@section('title', 'Profile')

@section('content')
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif
    <div class="modern-form-wrapper">
        <div class="form-panel">
            <form class="modern-form" action="{{ Route('profile.update') }}" method="post">
                @csrf
                @method('patch')

                <h3 class="modern-title">Update Profile Information</h3>
                <div class="input-wrapper">
                    <label for="name" class="floating-label">Enter Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}"
                        class="modern-input" />
                    @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="input-wrapper">
                    <label for="email" class="floating-label">Enter Email</label>
                    <input type="email" id="email" name="email" class="modern-input"
                        value="{{ old('email', auth()->user()->email) }}" />
                    @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="modern-submit">Save</button>
            </form>
        </div>

        <div class="form-panel">
            <form class="modern-form" action="{{ route('password.update') }}" method="post">
                @csrf
                @method('put')
                <h3 class="modern-title">Update Password</h3>
                <div class="input-wrapper">
                    <label for="current_password" class="floating-label">Current Password</label>
                    <input id="current_password" name="current_password" type="password" class="modern-input" />
                    @error('current_password','updatePassword') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="input-wrapper">
                    <label for="password" class="floating-label">New Password</label>
                    <input type="password" name="password" id="password" class="modern-input" />
                    @error('password','updatePassword') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="input-wrapper">
                    <label for="password_confirmation" class="floating-label">New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="modern-input" />
                    @error('password','updatePassword') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="modern-submit">Change Password</button>
            </form>
        </div>
    </div>
     <div class="form-panel">
    <div class="card">
        <form method="POST"  action="{{ route('user.profile.destroy') }}">
            @csrf
            @method('DELETE')
        <p>If you delete your account, this action cannot be undone.</p>
            <h2 class="modern-title">Delete Account</h2>
        
            <div class="input-wrapper">
                    <label for="password" class="floating-label">Current Password</label>
                    <input type="password" name="password" id="password" class="modern-input" />
                    @error('password','deletePassword') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
            <button class="modern-submit" onclick="confirm('Are You Sure You Want to delete this account?')">Delete Account</button>
        </form>
    </div>


@endsection