@extends('layouts.base')
@section('title', 'Rider Deatils')

@section('content')
    @if (session('message'))
        <div class="alert-success">{{ session('message') }}</div>
    @endif

    <div class="restaurant-wrapper">
        <div class="restaurant-header">
            <h2>{{ $rider->name }}</h2>
            <span class="status-badge 
                {{ $rider->status === 'verified' ? 'verified' :
        ($rider->status === 'rejected' ? 'rejected' : 'pending') }} ">
                {{ ucfirst($rider->status) }}
            </span>
        </div>

        <div class="restaurant-section">
            <h4>Contact Details</h4>
            <div class="section-grid">
                <div><strong>Email:</strong> {{ $rider->email }}</div>
                <div><strong>Phone:</strong> {{ $rider->phone }}</div>
                <div><strong>Vehicle:</strong> {{ ucfirst($rider->vehicle) }}</div>
            </div>
        </div>

        <div class="restaurant-section">
            <h4>Address</h4>
            <div class="section-grid">
                <div><strong>Street:</strong> {{ $rider->house_name }}</div>
                <div><strong>Building No/Name:</strong> {{ $rider['building_name/society'] }}</div>
                <div><strong>Area:</strong> {{ $rider->area }}</div>
                <div><strong>City:</strong> {{ $rider->city }}</div>

            </div>
        </div>

        <div class="restaurant-section">
            <h4>Documents</h4>
            <div class="doc-grid">
                <div class="doc-item">
                    <span>ID Document</span>
                    <a href="{{ asset('storage/' . $rider->id_document) }}" download><img
                            src="{{ asset('storage/' . $rider->id_document) }}" alt="ID Document" /></a>
                </div>
                <div class="doc-item">
                    <span>License Document</span>
                    <a href="{{ asset('storage/' . $rider->license_document) }}" download> <img
                            src="{{ asset('storage/' . $rider->license_document) }}" alt="License Document" /></a>
                </div>
                <div class="doc-item">
                    <span>Vehicle Document</span>
                    <a href="{{ asset('storage/' . $rider->vehicle_document) }}" download><img
                            src="{{ asset('storage/' . $rider->vehicle_document) }}" alt="Vehicle Document" /></a>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div style="text-align:center; margin-top:0.3em;">
            <a href="{{ route('delivery.edit', $rider->id) }}">
                <button class="card-button">Edit</button>
            </a>
        </div>
    </div>
@endsection