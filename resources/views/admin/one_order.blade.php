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

        <div class="order-card">
            <!-- Order Header -->
            <div class="order-header">
                <h2>Order #{{ $order->id }}</h2>
                <span class="status-badge {{ strtolower($order->status) }}">{{ ucfirst($order->status) }}</span>
            </div>

            <!-- Info -->
            <div class="order-info">
                <p><strong>User:</strong> {{ $order->user?->name ?? 'Guest' }} ({{ $order->user?->mobile_no ?? 'N/A' }})</p>
                <p><strong>Placed On:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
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
                                <th>Address</th>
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
                                <td><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Cancel Option -->
            @if($order->status === 'pending')
                <form action="{{ route('allOrders.destroy', $order->id) }}" method="post">
                    @csrf
                    @method('delete')
                    <input type="submit" value="Cancel Order" class="danger-btn" style="margin-top: 1rem;">
                </form>
            @endif
            <form action="{{ route('allOrders.updateStatus', $order->id) }}" method="POST"
                style="display:flex; flex-direction:column; gap:6px;">
                @csrf
                @method('PATCH')
                <label for="status">Status::</label>

                <select class="modern-input" name="status">
                    @foreach(['pending', 'confirmed', 'preparing', 'out_for_delivery', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
                <label for="payment_status">Payment Status::</label>

                <select class="modern-input" name="payment_status">
                    @foreach(['unpaid', 'paid', 'refunded'] as $pay)
                        <option value="{{ $pay }}" {{ $order->payment_status == $pay ? 'selected' : '' }}>
                            {{ ucfirst($pay) }}
                        </option>
                    @endforeach
                </select>
                <label for="delivery_status">Delivery Status::</label>

                <select class="modern-input" name="delivery_status">
                    @foreach(['not_assigned', 'assigned', 'picked', 'delivered'] as $d)
                        <option value="{{ $d }}" {{ $order->delivery_status == $d ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $d)) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="card-button">Update</button>
            </form>
        </div>
    </div>
@endsection