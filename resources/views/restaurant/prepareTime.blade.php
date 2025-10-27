@extends('layouts.base')
@section('title', 'Orders')
@section('content')
<div id="order-alert" style="color: red; font-weight: bold;"></div>
    <div class="orders-wrapper">
        <h1 class="orders-title">Your Orders</h1>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($orders->isEmpty())
            <p class="no-orders">You have not placed any orders yet.</p>
        @else
            <div class="orders-grid">
                @foreach($orders as $order)
                    <div class="order-card">
                        <!-- Header -->
                        <div class="order-header">
                            <h2>Order #{{ $order->id }}</h2>
                            <span class="status-badge {{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        </div>

                        <!-- Info -->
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
                                                        <img src="{{ asset("storage/" . $item->menuItem->image_url) }}"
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
                        @if($order->status == "pending")
                            <form action="{{ route('order.destroy', $order->id) }}" method="post">
                                @csrf
                                @method('delete')
                                <input type="submit" value="Cancle"  class="add-cart-btn-alt">
                            </form>
                        @endif
                        @if($order->status == "pending")
                            <form action="{{ route('restOrder.accept', $order->id) }}" method="post">
                                @csrf
                                @method('put')
                                <input type="submit" value="Accept" style="margin-top: 2px;" class="add-cart-btn-alt">
                            </form>
                        @endif

                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script src="{{ asset('storage/script.js') }}"></script>

@endsection<div>
    <!-- You must be the change you wish to see in the world. - Mahatma Gandhi -->
</div>
