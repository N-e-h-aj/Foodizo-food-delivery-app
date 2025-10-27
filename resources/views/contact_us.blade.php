@extends('layouts.base')

@section("content")
    <div class="modern-form-wrapper">
        <div class="form-image">
            <img src="{{ asset("storage/contact.png") }}" alt="Contact Icon" class="contact-icon" />
        </div>

        <div class="form-panel">
            <form method="POST" action="/contact" class="modern-form">
                @csrf
                @if (session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif
                <h2 class="modern-title">Help & Support</h2>

                <div class="input-wrapper">
                    <input type="text" id="name" name="name" class="modern-input" required />
                    <label for="name" class="floating-label">Your Name</label>
                    @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-wrapper">
                    <input type="email" id="email" name="email" class="modern-input" required />
                    <label for="email" class="floating-label">Email</label>
                    @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-wrapper">
                    <input type="text" id="subject" name="subject" class="modern-input" required />
                    <label for="subject" class="floating-label">Subject</label>
                    @error('subject') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-wrapper">
                    <textarea id="message" name="message" rows="4" class="modern-input" required></textarea>
                    <label for="message" class="floating-label">Your Message</label>
                    @error('message') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="modern-submit">Send Message</button>

            </form>
        </div>
    </div>
@endsection