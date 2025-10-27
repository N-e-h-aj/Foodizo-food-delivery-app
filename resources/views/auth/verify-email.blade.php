@extends('layouts.base')

@section('title', 'Verify Email')
@section('content')

    <div class="modern-form-wrapper">
        <div class="form-image">
            <img src="{{ asset('storage/verify-email.png') }}" alt="Login Icon" class="contact-icon">
        </div>
        <div class="form-panel">
            <form method="POST" action="/verify-email" class="modern-form">
                <!-- Include CSRF token if integrating back into Laravel -->
                @csrf
                @if (session('status'))
                    <div class="session-status">{{ session('status') }}</div>
                @endif
                <h2 class="modern-title">OTP Verification</h2>

                <div class="input-wrapper">
                    <input type="text" id="otp" name="otp" value="{{ old('otp') }}" class="modern-input" required
                        autofocus />
                    <label for="otp" class="floating-label">Enter OTP</label>
                    @error('otp') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="modern-submit">Verify</button>
              
            </form>
              <a href="{{ route('resend.otp') }}">
                    @csrf
                    <button type="submit" class="modern-submit">
                        {{ __('Resend OTP') }}
                    </button>
                </a>
        </div>
    </div>

@endsection