@extends('layouts.base')
@section('title', 'Home')

@section('content')
    <!-- Categories -->
    <div class="categories-section">
        <h2>What's on your mind?</h2>

        <div class="categories-wrapper">
            <button class="scroll-btn left" onclick="scrollCategories(-200)">&#8592;</button>

            <div class="categories-list" id="categoriesList">
                @foreach ($categories as $category)

                    <div class="category-item" onclick="loadMenus({{ $category->id }})">
                        <a href="{{Route("cat", 'cat=' . $category->id)  }}"> <img
                                src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
                            <p>{{ $category->name }}</p>
                        </a>
                    </div>
                @endforeach
            </div>

            <button class="scroll-btn right" onclick="scrollCategories(200)">&#8594;</button>
        </div>
    </div>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-text">
            <h1>Delicious Food Delivered to You</h1>
            <p>Explore top-rated restaurants and order your favorite dishes online. Fresh, fast, and fabulous!</p>
        </div>
        <div class="hero-image">
            <img src="{{ asset('storage/hero-image.webp') }}" alt="Delicious Food">
        </div>
    </section>
    @if ($restaurants->isEmpty())
        <section class="section">
            <h2>No restaurant found for selected city</h2>
        </section>
    @else

        <section class="section">
            <h2>Popular Restaurants</h2>
            <div class="grid">

                @foreach ($restaurants as $restaurant)
                    @php
                        $restaurantAddress = $restaurant->address
                    @endphp
                    <div class="card">
                        
                        @if($restaurant->is_currently_live)
                            <div class="status-badge verified">Live</div>
                        @else
                            <div class="status-badge rejected">Closed</div>
                           @endif
                        <img src="{{ asset('storage/' . $restaurant->profile_img) }}" alt="Restaurant 3">
                        <h3>{{$restaurant->rest_name}}</h3>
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
    @endif

    <!-- CTA -->
    <section class="section" style="text-align:center">
        <h2>Ready to Order?</h2>
        <p>Sign up or log in now and start enjoying delicious food from your favorite places.</p>
        <a href="{{ route('register') }}">
            <button class="card-button">Get Started</button>
        </a>
    </section>

    <!-- Scripts -->
    <script>
        const container = document.getElementById('categoriesList');
        const leftBtn = document.querySelector('.scroll-btn.left');
        const rightBtn = document.querySelector('.scroll-btn.right');

        function scrollCategories(scrollAmount) {
            container.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        }

        function updateScrollButtons() {
            const scrollLeft = container.scrollLeft;
            const maxScrollLeft = container.scrollWidth - container.clientWidth;

            leftBtn.style.display = scrollLeft > 0 ? 'block' : 'none';
            rightBtn.style.display = scrollLeft < maxScrollLeft ? 'block' : 'none';
        }

        // Update button visibility on scroll or resize
        container.addEventListener('scroll', updateScrollButtons);
        window.addEventListener('resize', updateScrollButtons);

        // Initialize on load
        window.addEventListener('load', updateScrollButtons);


    </script>

@endsection
<script>   document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('categoriesList');
        const leftBtn = document.querySelector('.scroll-btn.left');
        const rightBtn = document.querySelector('.scroll-btn.right');
        window.scrollCategories = function (scrollAmount) {
            container.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        };

        function updateScrollButtons() {
            const scrollLeft = container.scrollLeft;
            const maxScrollLeft = container.scrollWidth - container.clientWidth;

            leftBtn.style.display = scrollLeft > 0 ? 'block' : 'none';
            rightBtn.style.display = scrollLeft < maxScrollLeft ? 'block' : 'none';
        }

        container.addEventListener('scroll', updateScrollButtons);
        window.addEventListener('resize', updateScrollButtons);
        updateScrollButtons(); // Initialize
    });</script>