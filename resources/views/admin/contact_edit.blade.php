@extends('layouts.base')

@section("content")
<div class="modern-form-wrapper">
    <div class="form-panel">
        <form method="POST" action="{{ route('contact.update', $contact->id) }}" class="modern-form">
            @csrf
            @method('PUT')
  @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            <h2 class="modern-title">Edit Contact Message</h2>

            <div class="input-wrapper">
                <input type="text" id="name" name="name" class="modern-input" value="{{ old('name', $contact->name) }}" required />
                <label for="name" class="floating-label">Your Name</label>
                @error('name') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <input type="email" id="email" name="email" class="modern-input" value="{{ old('email', $contact->email) }}" required />
                <label for="email" class="floating-label">Email</label>
                @error('email') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <input type="text" id="subject" name="subject" class="modern-input" value="{{ old('subject', $contact->subject) }}" required />
                <label for="subject" class="floating-label">Subject</label>
                @error('subject') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <textarea id="message" name="message" rows="4" class="modern-input" required>{{ old('message', $contact->message) }}</textarea>
                <label for="message" class="floating-label">Your Message</label>
                @error('message') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="modern-submit">Update Message</button>

          
        </form>
    </div>
</div>
@endsection
