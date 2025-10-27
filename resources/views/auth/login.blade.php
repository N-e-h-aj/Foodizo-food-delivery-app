@extends('layouts.base')
@section('title','Login')

@section('content')

<div class="modern-form-wrapper">
    <div class="form-image">
        <img src="{{ asset('storage/login.png') }}"  alt="Login Icon" class="contact-icon">
    </div>

    <div class="form-panel">
        <form method="POST" action="{{ route('login') }}" class="modern-form">
            @csrf
            <h2 class="modern-title">Log In</h2>

            @if (session('status'))
                <div class="session-status">{{ session('status') }}</div>
            @endif

            <div class="input-wrapper">
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="modern-input" required autofocus />
                <label for="email" class="floating-label">Email</label>
                @error('email') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <input type="password" id="password" name="password" class="modern-input" required />
                <label for="password" class="floating-label">Password</label>
                @error('password') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="login-options">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                @endif
            </div>

            <button type="submit" class="modern-submit">Log In</button>
            <p class="login-link">Don't have an account? <a href="{{ url('register') }}">Register here</a></p>
        
        </form>
    </div>
</div>
@endsection
