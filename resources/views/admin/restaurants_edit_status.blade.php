@extends('layouts.base')

@section('content')
<div class="form-panel">
<div class="form-container">

    <form action="{{ route('restaurant.updateStatus', $registeredData->id) }}" method="POST" class="modern-form">
        @csrf
        @method('PUT')
    <h2 class="form-title">Change Verification Status</h2>

        <div class="input-wrapper">
            <label for="verified" class="floating-label">Select Status</label>
            <select name="verified" id="verified" class="modern-input">
                <option value="pending" {{ $registeredData->verified === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="verified" {{ $registeredData->verified === 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="rejected" {{ $registeredData->verified === 'rejected' ? 'selected' : '' }}>Reject</option>
            </select>
        </div>

        <button type="submit" class="modern-submit">Update Status</button>
    </form>
</div>
</div>
@endsection
