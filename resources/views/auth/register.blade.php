@extends('layouts.base')

@section("content")
<div class="modern-form-wrapper">
    <div class="form-image">
        <img src="{{ asset('storage/register.jpg') }}" alt="Join Us">
    </div>
    <div class="form-panel">
        <form method="POST" action="{{ route('register', 'type=' . request('type')) }}" class="modern-form">
            @csrf

            <h2 class="modern-title">Create Account</h2>

            <div class="input-wrapper">
                <input type="text" id="name" name="name" class="modern-input" required />
                <label for="name" class="floating-label">Name</label>
                @error('name') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <input type="email" id="email" name="email" class="modern-input" required />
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

            <button type="submit" class="modern-submit">Register</button>

            <p class="login-link">Already have an account? <a href="{{ url('login') }}">Login here</a></p>
        </form>
    </div>
</div>
@endsection
