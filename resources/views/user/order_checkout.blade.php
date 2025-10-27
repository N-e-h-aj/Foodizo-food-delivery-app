@extends('layouts.base')
@section('title', 'Checkout')
@section('content')
    <div class="checkout-wrapper">
        <h1 class="checkout-title">Order Checkout</h1>
  @if(session('error'))
    <div>{{ session('error') }}</div>
@endif
 @if(session('message'))
    <div>{{ session('message') }}</div>
@endif

        
        <div class="order-summary">
            <h2 class="summary-heading">Order Summary</h2>
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cartItems as $item)
                        <tr>
                            <td>{{ $item->menu->name }}</td>
                            <td>₹{{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="summary-totals">
                <div><span>Subtotal:</span> <span>₹{{ number_format($subtotal, 2) }}</span></div>
                <div><span>Delivery:</span> <span>₹{{ number_format($deliveryCharge, 2) }}</span></div>
                <div><span>GST (18%):</span> <span>₹{{ number_format($gstAmount, 2) }}</span></div>
                <hr>
                <div class="total"><span>Total:</span> <span>₹{{ number_format($total, 2) }}</span></div>
            </div>
        </div>

        <form method="POST" action="{{ route('order.store') }}" class="checkout-form">
            @csrf
            <h2 class="form-heading">Delivery Details</h2>
            <label for="phone_no" class="form-label">Mobile No</label>
            <input type="text" name="phone_no" id="phone_no" class="form-textarea" placeholder="Enter your mobile no" />
            @error('phone_no')
                <span>{{ $message }}</span>
            @enderror<label for="address" class="form-label">Delivery Address</label>
            <p class="form-label">*Note : Add precise address as this will be used for you food delivery*</p>
            <textarea name="address" id="address" rows="4" class="form-textarea"
                placeholder="Enter your delivery address"></textarea>
            <label for="city" class="form-label">City</label>
            <input name="city" type="text" id="city" class="form-textarea" placeholder="Enter City" />
            @error('city')
                             <span>{{ $message }}</span>
            @enderror <label for="state" class="form-label">State</label>
            <input name="state" id="state" type="text" class="form-textarea" placeholder="Enter State" />
            @error('state')
                             <span>{{ $message }}</span>

            @enderror
            <button type="submit" class="form-submit">Place Order</button>
        </form>
    </div>

@endsection