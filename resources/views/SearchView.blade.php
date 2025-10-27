@extends('layouts.base')
@section('title',"Search")
@section('content')
@if($results->isEmpty())
    <p>No results found.</p>
@else
    @switch($type)

        @case('menu')
        <section class="section">
            <h2>Menus</h2>
            <div class="grid" id="menuSection">

                @foreach ($results as $menu_items)
                     <div class="card">
                        <img src="{{ asset('storage/' . $menu_items->image_url) }}" alt="Restaurant 3">
                        <h3>{{$menu_items->restaurant->rest_name}}</h3>
                        <p>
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
                            <a href="{{ route('cart.create', $menu_items->id) }}">
                                @csrf
                                <button type="submit" class="card-button">Add to Cart</button>
                            </a>
                        </div>
                    </article>
                @endforeach
           </div>
           </section>
            @break

        @case('category')    
        <section class="section">
            <h2>Items by Category</h2>
            <div class="grid" id="menuSection">

                @foreach ($results as $menu_items)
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
                            <a href="{{ route('cart.create', $menu_items->id) }}">
                                @csrf
                                <button type="submit" class="card-button">Add to Cart</button>
                            </a>
                        </div>
                    </article>
                @endforeach
           </div>
           </section>
            @break
        @case('restaurant')
        <section class="section">
        <h2>Restaurants</h2>
        <div class="grid">

        @foreach ($results as $restaurant)
            @php
                $restaurantAddress = $restaurant->address
            @endphp
            <div class="card">
                <img src="{{ asset('storage/'. $restaurant->profile_img ) }}" alt="Restaurant 3">
                <h3>{{$restaurant->rest_name}}</h3>
                <p>Adress:</p>
                <p>
                    <b>Address:</b>
                    {{ $restaurantAddress->shop_no }},
                    {{ $restaurantAddress->building_no }},
                    {{ $restaurantAddress->area }},
                    {{ $restaurantAddress->city }}
                </p>
                <a href="view-menu?id={{$restaurant->id}}"><button class="card-button">View Menu</button></a>
            </div>
        @endforeach
        </div>
    </section>
        @break
        @default
            <p>Unknown type.</p>
    @endswitch
@endif
<div>
    <!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->
</div>
@endsection
