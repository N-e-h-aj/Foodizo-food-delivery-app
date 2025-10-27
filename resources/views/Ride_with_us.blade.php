@extends('layouts.base')
@section('title', 'Ride With Us')

@section('content')
    <!-- Hero Section -->
    
    <section class="hero">
        <div class="hero-text">
            <h1>Ride With Foodizo</h1>
            <p>Earn, explore, and be part of the food delivery revolution.</p>
        </div>
        <div class="hero-image">
            <img src="{{ asset("storage/vision.jpg") }}" alt="Foodizo Rider">
        </div>
    </section>

    <!-- Why Join -->
    <section class="section about-story">
        <div class="container">
            <h2>Why Ride With Us?</h2>
            <p>
                At <b>Foodizo</b>, our riders are the heart of our service.
                We provide the tools, flexibility, and support you need
                to deliver happiness and earn more on your own schedule.
            </p>
        </div>
    </section>

    <!-- Rider Benefits -->
    <section class="section about-mission">
        <div class="grid three-col">
            <div class="card">
                <h3>💰 Flexible Earnings</h3>
                <p>Work when you want and get paid weekly. The more you deliver, the more you earn.</p>
            </div>
            <div class="card">
                <h3>🕒 Flexible Hours</h3>
                <p>Choose your shifts, whether part-time, full-time, or just weekends.</p>
            </div>
            <div class="card">
                <h3>🚀 Growth</h3>
                <p>Be part of a growing network with opportunities for bonuses & rewards.</p>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section about-values">
        <h2>How It Works</h2>
        <div class="grid three-col">
            <div class="card">
                <h3>1. Sign Up</h3>
                <p>Complete the quick online registration form to get started.</p>
            </div>
            <div class="card">
                <h3>2. Get Verified</h3>
                <p>Submit your documents (ID, license, bike info) and get approved fast.</p>
            </div>
            <div class="card">
                <h3>3. Start Delivering</h3>
                <p>Log in, accept orders, and deliver food while earning money on the go.</p>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="section" style="text-align:center">
        <h2>Become a Foodizo Rider Today</h2>
        <p>Ready to hit the road and start earning? Join our growing team of riders today.</p>
        <a href="/register?type=delivery"><button class="card-button">Get Started</button></a>

    </section>
@endsection