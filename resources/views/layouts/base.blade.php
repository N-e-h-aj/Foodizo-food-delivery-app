<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Food Order')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('storage/script.js') }}"></script>
</head>

<body>
    <div id="preloader">
        <div class="spinner"></div>
    </div>
    <script>
        window.addEventListener('load', function () {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.classList.add('hidden');
            }
        });
    </script>
    @auth

        @includeIf('layouts.partials.nav.' . Auth::user()->type)
    @else
        @include('layouts.partials.nav.guest')
    @endauth

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-container">
            <!-- Logo + Copy -->
            <div class="footer-logo">
                <h2>🍴 Foodizo</h2>
                <p>© {{ date('Y') }} Foodizo Limited</p>
            </div>

            <!-- Company -->
            <div class="footer-column">
                <h4>Company</h4>
                <ul>
                    <li><a href="aboutUs">About Us</a></li>
                    <li><a href="career">Careers</a></li>
                    <li><a href="team">Team</a></li>
                    <li><a href="corporate">Foodizo Corporate</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer-column">
                <h4>Contact Us</h4>
                <ul>
                    <li><a href="/contact_us">Help & Support</a></li>
                    <li><a href="/register?type=restaurant">Partner with us</a></li>
                    <li><a href="/RideWithUs">Ride with us</a></li>
                </ul>
            </div>

            <!-- Available in -->
            <div class="footer-column">
                <h4>Available In</h4>
                <ul>
                    @php
                        $i = 0;
                    @endphp
                    @foreach ($adressCity as $city)
                        @if ($i == 5)
                            @break
                        @endif
                        <li>{{$city}}</li>
                        @php
                            $i++;
                        @endphp
                    @endforeach
                </ul>
            </div>
        </div>
    </footer>
</body>

</html>