@extends('layouts.base')

@section('title', 'Order Details')

@section('content')
    <div class="orders-wrapper">
        <h1 class="orders-title">Order #{{ $order->id }}</h1>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="order-card">
            <!-- Order Header -->
            <div class="order-header">
                <h2>Order #{{ $order->id }}</h2>
                <span class="status-badge {{ strtolower($order->status) }}">{{ ucfirst($order->status) }}</span>
            </div>

            <!-- Info -->
            <div class="order-info">
                <p><strong>User:</strong> {{ $order->user?->name ?? 'Guest' }} ({{ $order->user?->mobile_no ?? 'N/A' }})</p>
                <p><strong>Placed On:</strong> {{ $order->created_at }}</p>
                <p><strong>Delivery Address:</strong> {{ $order->delivery_address }}</p>
                <p><strong>Total Amount:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
                <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
                <p><strong>Delivery Status:</strong> {{ ucfirst($order->delivery_status) }}</p>
            </div>

            <!-- Items Table -->
            <div class="order-items">
                <h4>Items</h4>
                <div class="items-table-container">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Restaurant Name</th>
                                <th>Restaurant address</th>
                                <th>Delivery Address</th>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->restaurant->rest_name }}</td>
                                    <td>
                                        {{$item->restaurant->address->shop_no}} , {{$item->restaurant->address->building_no}} ,{{$item->restaurant->address->area}},{{$item->restaurant->address->tower}}{{$item->restaurant->address->city}}
                                    </td>
                                    <td>{{ $order->delivery_address }}</td>
                                    
                                    <td class="item-cell">
                                        @if($item->menuItem?->image_url)
                                            <img src="{{ asset('storage/' . $item->menuItem->image_url) }}"
                                                alt="{{ $item->menuItem->name }}">
                                        @endif
                                        <span>{{ $item->menuItem?->name ?? 'Unknown Item' }}</span>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>₹{{ number_format($item->price, 2) }}</td>
                                </tr>
                            @endforeach
                            <tr class="order-total-row">
                                <td><strong>Total</strong></td>
                                <td></td>
                                <td></td><td></td>
                                <td></td><td><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="section">
            @if ($order->delivery_status != "delivered")
                <form action="{{ route('deliveries.cancel', $order->id) }}" method="POST">
                    @csrf
                    <input type="submit" value="Cancel Order" class="danger-btn">
                </form>
</div>
                @if($order->delivery_status != "picked")

                    <form action="{{ route('deliveries.updateStatus', $order->id) }}" method="POST"
                        style="display:flex; flex-direction:column; gap:6px;">
                        @csrf
                        <input type="hidden" name="delivery_status" value="picked">
                        <button type="submit" class="card-button">Mark As Picked</button>
                    </form>

                @endif


            @endif

            @if($order->delivery_status == "picked")
                @if($order->otp == null)

                    <form action="{{ route('deliveries.generateOTP', $order->id) }}" method="POST"
                        style="display:flex; flex-direction:column; gap:6px;">
                        @csrf
                        <button type="submit" class="card-button">Mark As Delivered</button>
                    </form>

                @endif

                @if($order->delivery_status == "picked" && $order->otp)
                    <form action="{{ route('deliveries.verifyOTP', $order->id) }}" method="POST"
                        style="display:flex; flex-direction:column; gap:6px;">
                        @csrf
                        <input type="text" name="otp" class="modern-input" style="margin-top: 0.2em;" placeholder="Enter OTP">
                        @error('otp')<span class="error-msg">{{ $message }}</span>
                        @enderror
                        <button type="submit" class="card-button">Verify OTP And Mark As Delivered</button>
                    </form>
                    <form action="{{ route('deliveries.generateOTP', $order->id) }}" method="POST"
                        style="display:flex; flex-direction:column; gap:6px;">
                        @csrf
                        <button type="submit" class="card-button">Regenerate OTP</button>
                    </form>
                @endif

            @endif

        </div>
    </div>
@endsection