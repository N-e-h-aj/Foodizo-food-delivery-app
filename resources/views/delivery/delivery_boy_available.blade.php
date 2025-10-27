@extends('layouts.base')
@section('title', 'Availability')

@section('content')
    <!-- Delivery Header -->
   

    <section class="section delivery-status">
        <h1>Online Status</h1>
        <P>Your online status will be shown to restaurants so that you can receive order.</P>
        <form action="{{ route('delivery.toggleStatus') }}" method="POST">
            @csrf
            <label class="switch">
                <input type="checkbox" name="is_online" onchange="this.form.submit()" {{ $delivery->availability != "offline" ? 'checked' : '' }}>
                <span class="slider round"></span>
            </label>
            
            <span>{{ $delivery->availability != "offline" ? 'Online' : 'Offline' }}</span>
        </form>
    </section>

@endsection