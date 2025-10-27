@extends('layouts.base')
@section('title', 'Menu Items')

@section('content')
    @if (!$menus->isEmpty())
        <section class="section" style="text-align:center">
           <h2>{{$restaurant[0]['rest_name']}} Restaurant</h2>
            <p>
                <b>Address:</b>
                {{ $restaurant[0]['address']['shop_no'] }},
                {{ $restaurant[0]['address']['building_no'] }},
                {{ $restaurant[0]['address']['area'] }},
                {{ $restaurant[0]['address']['city'] }}
            </p>
            <div class="grid" id="menuSection">

                @foreach ($menus as $menu_items)

                    <article class="card">
                        <div class="card-content">
                            <img src="{{ asset('storage/' . $menu_items->image_url) }}" class="product-image"
                                alt="{{ $menu_items->name }}">

                            <h3>{{ $menu_items->name }}</h3>
                            <p>{{ $menu_items->description }}</p>
                            <p><b>Price:</b> ₹{{ $menu_items->price }}</p>
                            <form action="{{ route('cart.create', $menu_items->id) }}">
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