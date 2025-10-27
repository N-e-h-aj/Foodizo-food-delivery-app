@extends('layouts.base')
@section('title', 'Home')

@section('content')
    @if (!$menus->isEmpty())
        <section class="section">
            <h2>Popular Menus</h2>
            <div class="grid" id="menuSection">

                @foreach ($menus as $menu_items)
                    <article class="card">
                        <div class="card-content">


                            <img src="{{ asset('storage/' . $menu_items->image_url) }}" class="product-image"
                                alt="{{ $menu_items->name }}">

                            <h3>{{ $menu_items->name }}</h3>
                            <p>{{ $menu_items->description }}</p>
                            <p><b>Price:</b> ₹{{ $menu_items->price }}</p>
                            @php
                                $restaurantAddress = $menu_items->restaurant->address
                            @endphp
                            <p>
                                <b>Address:</b>
                                {{ $restaurantAddress->shop_no }},
                                {{ $restaurantAddress->building_no }},
                                {{ $restaurantAddress->area }},
                                {{ $restaurantAddress->city }}
                            </p>
                            <form action="{{ route('cart.store', $menu_items->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="card-button">Add to Cart</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @else
        <section class="section">
            <h2>No Items Found</h2>
        </section>
    @endif


@endsection