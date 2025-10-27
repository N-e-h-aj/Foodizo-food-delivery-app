@extends('layouts.base')

@section("content")
    <div class="modern-form-wrapper">
         <div class="form-image">
        <img src="{{ asset("storage/reset-pswd.jpg") }}"alt="Fogot Password Icon" class="contact-icon">
    </div>
        <div class="form-panel">
            <form method="POST" action="/reset-password" class="modern-form">
                <h2 class="modern-title">Reset Password</h2>
                @csrf

                <div class="input-wrapper">
                    <label for="password" class="floating-label">New Password</label>
                    <input id="password" type="password" name="password" class="modern-input" required>
                @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-wrapper">
                    <label for="password_confirmation" class="floating-label">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="modern-input" required>
                </div>

                <button type="submit" class="modern-submit">Reset Password</button>

            </form>
        </div>
    </div>
@endsection