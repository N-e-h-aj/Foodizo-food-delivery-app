@extends('layouts.base')
@section('title', 'Add to Cart')
@section('content')

<div class="cart-page">
    <div class="product-card-alt">
@php $men_item = $menu->getAttributes();
@endphp
        <img src="{{ asset('storage/' . $menu->image_url) }}" class="product-image-alt" alt="{{ $menu->name }}">

        <div class="product-info-alt">
            <h2 class="product-title-alt">{{ $menu->name }}</h2>
            <p class="product-desc-alt">{{ $menu->description }}</p>
            <p class="product-price-alt">
                <b>Price: ₹</b><span id="total-price">{{ number_format($menu->price, 2) }}</span>
            </p>

            <form method="POST" action="{{ route('cart.store',$menu->id) }}">
                @csrf
                <div class="quantity-container-alt">
                    <label for="quantity" class="quantity-label-alt">Quantity:</label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" class="quantity-input-alt" required>
                </div>

                <button type="submit" class="add-cart-btn-alt">Add to Cart</button>
            </form>
        </div>
    </div>
</div>

<!-- Dynamic price script -->
<script>
    const pricePerItem = {{ $menu->price }};
    const quantityInput = document.getElementById('quantity');
    const totalPriceElem = document.getElementById('total-price');

    quantityInput.addEventListener('input', function() {
        let qty = parseInt(this.value);
        if (isNaN(qty) || qty < 1) qty = 1;
        totalPriceElem.textContent = (pricePerItem * qty).toFixed(2);
    });
</script>

@endsection
