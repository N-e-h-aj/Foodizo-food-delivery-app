@extends('layouts.visitor')

@section('content')
<div class="modern-form-wrapper">
    <div class="form-panel">
        <h2 class="modern-title">Restaurant Login</h2>
        <form method="POST" action="{{ route('restaurant.login.submit') }}" class="modern-form">
            @csrf

            <div class="input-wrapper">
                <input type="email" name="email" class="modern-input" required>
                <label class="floating-label">Email</label>
            </div>

            <div class="input-wrapper">
                <input type="password" name="password" class="modern-input" required>
                <label class="floating-label">Password</label>
            </div>

            <button type="submit" class="modern-submit">Login</button>
        </form>
    </div>
</div>
@endsection
