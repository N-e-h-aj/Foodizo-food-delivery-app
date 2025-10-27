@extends('layouts.base')
@section('title', 'Orders')

@section('content')
    <div id="order-alert" style="color: red; font-weight: bold;"></div>

    <div class="orders-wrapper">
        <h1 class="orders-title">Your Orders</h1>

        {{-- Success Alert --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- No Orders --}}

        <div class="orders-grid">
            <div class="order-card">
                <!-- Header -->
                <div class="order-header">
                    <h2>Order #{{ $order->id }}</h2>
                    <span class="status-badge {{ $order->status }}">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>

                <!-- Order Info -->
                <div class="order-info">
                    <p><strong>Placed on:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Delivery Address:</strong> {{ $order->delivery_address }}</p>
                    <p><strong>Total Amount:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
                    <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
                    <p><strong>Delivery Status:</strong> {{ ucfirst($order->delivery_status) }}</p>
                </div>

                <!-- Items -->
                <div class="order-items">
                    <h4>Items</h4>
                    <div class="items-table-container">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td class="item-cell">
                                            @if($item->menuItem->image_url)
                                                <img src="{{ asset('storage/' . $item->menuItem->image_url) }}"
                                                    alt="{{ $item->menuItem->name }}">
                                            @endif
                                            <span>{{ $item->menuItem->name }}</span>
                                        </td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>₹{{ number_format($item->price, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="order-total-row">
                                    <td><strong>Total</strong></td>
                                    <td></td>
                                    <td><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Actions -->
                <div class="order-actions" style="margin-top: 12px;">
                    {{-- Update Status (only if active) --}}
                    @if($order->status !== 'cancelled' && $order->status !== 'completed')
                        <form action="{{ route('restOrder.updateStatus', $order->id) }}" method="POST"
                            style="margin-bottom: 8px;">
                            @csrf
                            @method('PUT')

                            <label for="status-{{ $order->id }}"><strong>Update Status:</strong></label>
                            <select id="status-{{ $order->id }}" name="status" class="modern-input" style="margin-top: 5px;">
                                @foreach(['pending', 'confirmed', 'preparing', 'out_for_delivery', 'cancelled'] as $st)
                                    <option value="{{ $st }}" {{ $order->status == $st ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $st)) }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="card-button" style="margin-top: 8px;">Update</button>
                        </form>
                    @endif

                    {{-- Cancel (only if pending) --}}
                    @if($order->status == "pending")
                        <form action="{{ route('order.destroy', $order->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="submit" value="Cancel Order" class="danger-btn">
                        </form>
                    @endif
                </div>

            </div><!-- /.order-card -->
        </div><!-- /.orders-grid -->

    </div>
@endsection