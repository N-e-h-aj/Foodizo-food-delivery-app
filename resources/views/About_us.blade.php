@extends('layouts.base')
@section('title', 'About Us')

@section('content')
    <!-- Hero Section -->
    <section class="hero about-hero">
        <div class="hero-text">
            <h1>About Foodizo</h1>
            <p>Your favorite food, delivered with love & speed.</p>
        </div>
        <div class="hero-image">
            <img src="https://cdn.prod.website-files.com/64271bfe7740d26d891438c0/66fc5959c5291ae0fc11cb5f_66c8b08f6b97285d1b294878_SeptemberArticles4.webp" alt="Foodizo Delivery">
        </div>
    </section>

    <!-- Our Story -->
    <section class="section about-story">
        <div class="container">
            <h2>Our Story</h2>
            <p>
                At <b>Foodizo</b>, we believe food is more than just a meal – 
                it’s an experience. Born with the mission to bring delicious
                dishes from local restaurants straight to your doorstep,
                Foodizo connects food lovers with their favorite places in just a few clicks.
            </p>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="section about-mission">
        <div class="grid two-col">
            <div class="card">
                <h3>Our Mission</h3>
                <p>
                    To deliver fresh, affordable, and mouth-watering meals 
                    while supporting local restaurants and ensuring a seamless 
                    ordering experience for our customers.
                </p>
            </div>
            <div class="card">
                <h3>Our Vision</h3>
                <p>
                    To become the most trusted food delivery platform that 
                    makes every dining experience joyful and convenient 
                    for everyone, everywhere.
                </p>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="section about-values">
        <h2>What We Stand For</h2>
        <div class="grid three-col">
            <div class="card">
                <h3>🍲 Quality</h3>
                <p>We partner only with trusted restaurants to bring you the best flavors.</p>
            </div>
            <div class="card">
                <h3>⚡ Speed</h3>
                <p>From kitchen to doorstep, our deliveries are fast and reliable.</p>
            </div>
            <div class="card">
                <h3>❤️ Care</h3>
                <p>Your happiness is our priority – every meal is handled with love.</p>
            </div>
        </div>
    </section>

@endsection
