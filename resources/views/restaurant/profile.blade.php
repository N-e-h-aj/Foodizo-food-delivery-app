@extends('layouts.restaurant')

@section('title', 'Profile')

@section('content')
    <h2>Restaurant Profile 👤</h2>
    <p>Update your restaurant details.</p>

    <form method="POST" action="" class="modern-form">
        @csrf @method('PUT')

        <div class="input-wrapper">
            <input type="text" name="owner_name" value="{{ $restaurant->owner_name }}" class="modern-input" required>
            <label class="floating-label">Owner Name</label>
        </div>

        <div class="input-wrapper">
            <input type="text" name="restaurant_name" value="{{ $restaurant->rest_name }}" class="modern-input" required>
            <label class="floating-label">Restaurant Name</label>
        </div>

        <div class="input-wrapper">
            <input type="text" name="address" value="{{ $restaurant->address }}" class="modern-input" required>
            <label class="floating-label">Address</label>
        </div>

        <div class="input-wrapper">
            <input type="tel" name="phone" value="{{ $restaurant->mobile_no }}" class="modern-input" required>
            <label class="floating-label">Phone</label>
        </div>

        <button type="submit" class="modern-submit">Save Changes</button>
    </form>
@endsection
