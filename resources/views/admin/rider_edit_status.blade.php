@extends('layouts.base')

@section('content')
<div class="form-panel">
    <div class="form-container">

        <form action="{{ route('riders.updateStatus', $rider->id) }}" method="POST" class="modern-form">
            @csrf
            @method('PUT')
            <h2 class="form-title">Change Rider Status</h2>

            <div class="input-wrapper">
                <label for="status" class="floating-label">Select Status</label>
                <select name="status" id="status" class="modern-input">
                    <option value="pending" {{ $rider->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="verified" {{ $rider->status === 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="rejected" {{ $rider->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <button type="submit" class="modern-submit">Update Status</button>
        </form>

    </div>
</div>
@endsection
