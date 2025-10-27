@extends('layouts.base')
@section('title', 'Your Cart')

@section('content')
<div class="cart-container section">
    <h1 style="text-align:center; margin-bottom:20px;">Your Cart</h1>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
     @if(session('message'))
        <div class="alert-error">{{ session('message') }}</div>
    @endif

    @if($cart->isEmpty())
        <p style="text-align:center;">Your cart is empty.</p>
    @else
        <div class="grid">
            @foreach($cart as $item)
                <div class="product-card">
                    <img src="{{ asset('storage/' . $item->menu->image_url) }}" alt="{{ $item->menu->name }}">
                    <div>
                        <h3>{{ $item->menu->name }}</h3>
                        <p>{{ $item->menu->description }}</p>
                        <p><b>Price:</b> ₹{{ number_format($item->menu->price, 2) }}</p>
                        <p><b>Total:</b> ₹{{ number_format($item->menu->price * $item->quantity, 2) }}</p>

                        <form method="POST" action="{{ route('cart.update', $item->id) }}">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width:60px; margin-right:10px; padding:5px; border-radius:4px; border:1px solid #ccc;">
                            <button type="submit" class="card-button">Update</button>
                        </form>

                        <form method="POST" action="{{ route('cart.destroy', $item->id) }}" style="margin-top:10px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="card-button" style="background-color:#e3342f;">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        @php
            $grandTotal = $cart->sum(fn($item) => $item->menu->price * $item->quantity);
        @endphp
        <div style="text-align:center; margin-top:30px;">
            <h3>Grand Total: ₹{{ number_format($grandTotal, 2) }}</h3>
            <!-- Order Now Button -->
            <a href="{{ Route('order.create') }}">
                <button type="submit" class="card-button" style="background-color:#28a745;">Order Now</button>

            </a>

        </div>
    @endif
</div>
@endsection
