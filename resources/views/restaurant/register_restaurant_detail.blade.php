@extends('layouts.base')

@section('content')
 @if (session('message'))
    <div class="alert-success">{{ session('message') }}</div>
    @endif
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

            <div><strong>Shop No:</strong> {{ $registeredData->address->shop_no }}</div>
            <div><strong>Building:</strong> {{ $registeredData->address->building_no }}</div>
            <div><strong>Area:</strong> {{ $registeredData->address->area }}</div>
            <div><strong>City:</strong> {{ $registeredData->address->city }}</div>
        </div>
    </div>
    <div class="restaurant-section">
        <h4>Timing</h4>
       <div class="section-grid">
            <div><strong>Open Time:</strong>{{ \Carbon\Carbon::createFromTimeString($registeredData->open_time)->format('g:i A') }} </div>
            <div><strong>Close Time:</strong>{{ \Carbon\Carbon::createFromTimeString($registeredData->close_time)->format('g:i A') }}</div>
        </div>
</div>

    <div class="restaurant-section">
        <h4>Documents</h4>
        <div class="doc-grid">
            <div class="doc-item">
                <span>PAN Document</span>
                <img src="{{ asset('storage/'.$registeredData->pan_doc) }}" alt="PAN" />
            </div>
            <div class="doc-item">
                <span>FSSAI Document</span>
                <img src="{{ asset('storage/'.$registeredData->fssai_doc) }}" alt="FSSAI" />
            </div>
            <div class="doc-item">
                <span>Menu Image</span>
                <img src="{{ asset('storage/'.$registeredData->menu_img) }}" alt="Menu" />
            </div>
            <div class="doc-item">
                <span>Profile Image</span>
                <img src="{{ asset('storage/'.$registeredData->profile_img) }}" class="profile-pic" alt="Profile" />
            </div>
        </div>
    </div>
</div>
<div class="section" style="text-align: center;">
   <a href="{{ Route('register_restaurant.edit',$registeredData->id) }}">
                                <button class="card-button">Edit</button></a>

</div>
@endsection
