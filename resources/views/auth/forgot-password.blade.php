@extends('layouts.base')

@section("content")
    <div class="modern-form-wrapper">

        <div class="form-panel">

<div class="form-image">
        <img src="{{ asset("storage/forgot-pswd.png") }}" alt="Forgot Password Icon" class="contact-icon"></div>
            <!-- Example session status (can be dynamically shown) -->
            <!-- <div class="status-message">We have emailed your password reset link!</div> -->

            <form method="POST" action="/forgot-password" class="modern-form">
                <!-- Laravel CSRF token if needed -->
                @csrf
               
                <h2 class="modern-title">Forgot Password</h2>

                @csrf
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" class="modern-input" required />
                    <label for="email" class="floating-label">Email</label>
                    @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="modern-submit">Get OTP</button>

            </form>
        </div>
@endsection