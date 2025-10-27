@extends('layouts.base')

@section('content')
    <div class="restaurant-wrapper">
        <div class="restaurant-header">
            <h2>{{ $registeredData->rest_name }}</h2>
            <span class="status-badge 
        {{ $registeredData->verified === 'verified' ? 'verified' :
        ($registeredData->verified === 'rejected' ? 'rejected' : 'pending') }} ">
                {{ ucfirst($registeredData->verified) }}
            </span>
        </div>

        <div class="restaurant-section">
            <h4>Owner & Contact</h4>
            <div class="section-grid">
                <div><strong>Owner Name:</strong> {{ $registeredData->owner_name }}</div>
                <div><strong>Mobile:</strong> {{ $registeredData->mobile_no }}</div>
                <div><strong>Restaurant Mobile:</strong> {{ $registeredData->rest_mobile_no }}</div>
                <div><strong>FSSAI No:</strong> {{ $registeredData->fssai_no }}</div>
                <div><strong>GST No:</strong> {{ $registeredData->gst_no }}</div>
            </div>
        </div>

        <div class="restaurant-section">
            <h4>Bank Details</h4>
            <div class="section-grid">
                <div><strong>Account No:</strong> {{ $registeredData->acc_no }}</div>
                <div><strong>IFSC Code:</strong> {{ $registeredData->ifsc_no }}</div>
            </div>
        </div>

        <div class="restaurant-section">
            <h4>Address</h4>
            <div class="section-grid">

                <div><strong>Shop No:</strong> {{ $adress->shop_no }}</div>
                <div><strong>Building:</strong> {{ $adress->building_no }}</div>
                <div><strong>Area:</strong> {{ $adress->area }}</div>
                <div><strong>City:</strong> {{ $adress->city }}</div>
            </div>
        </div>
        <div class="restaurant-section">
            <h4>Timing</h4>
            <div class="section-grid">
                <div><strong>Open
                        Time:</strong>{{ \Carbon\Carbon::createFromTimeString($registeredData->open_time)->format('g:i A') }}
                </div>
                <div><strong>Close
                        Time:</strong>{{ \Carbon\Carbon::createFromTimeString($registeredData->close_time)->format('g:i A') }}
                </div>
            </div>
        </div>
        <div class="restaurant-section">
            <h4>Documents</h4>
            <div class="doc-grid">
                <div class="doc-item">
                    <span>PAN Document</span>
                    <a href="{{ asset('storage/' . $registeredData->pan_doc) }}"
                        download="{{ asset('storage/' . $registeredData->pan_doc) }}"> <img
                            src="{{ asset('storage/' . $registeredData->pan_doc) }}" alt="PAN" /></a>
                </div>
                <div class="doc-item">
                    <span>FSSAI Document</span>
                    <a href="{{ asset('storage/' . $registeredData->fssai_doc) }}"
                        download="{{ asset('storage/' . $registeredData->pan_doc) }}"><img
                            src="{{ asset('storage/' . $registeredData->fssai_doc) }}" alt="FSSAI" /></a>
                </div>
                <div class="doc-item">
                    <span>Menu Image</span>
                    <a href="{{ asset('storage/' . $registeredData->menu_img) }}"
                        download="{{ asset('storage/' . $registeredData->menu_img) }}"><img
                            src="{{ asset('storage/' . $registeredData->menu_img) }}" alt="Menu" /></a>
                </div>
                <div class="doc-item">
                    <span>Profile Image</span>
                    <a href="{{ asset('storage/' . $registeredData->profile_img) }}"
                        download="{{ asset('storage/' . $registeredData->profile_img) }}"><img
                            src="{{ asset('storage/' . $registeredData->profile_img) }}" class="profile-pic"
                            alt="Profile" /></a>
                </div>
            </div>
        </div>
    </div>
@endsection