<header class="header">
    <nav class="navbar">
        <div class="navbar-left">
            <div class="logo"> Foodizo</div>
            <form class="search-form" action="{{ Route("set.city") }}" method="GET">
                <select name="city" id="city" onchange="this.form.submit()">
                    @foreach ($adressCity as $city)
                        <option value="{{ $city }}" {{ $city == request()->cookie('user_city') ? 'selected' : '' }}>
                            {{ $city }}
                        </option>
                    @endforeach
                </select>
            </form>
            <!-- Search + Filters -->
            <form class="search-form" method="GET" action="{{ route('search.setView') }}">
                <select name="type" id="searchType">
                    <option value="restaurant">Restaurants</option>
                    <option value="menu">Menu</option>
                    <option value="category">Category</option>
                </select>

                <!-- Search Input -->
                <input type="text" name="q" id="searchInput" placeholder="Search..." required />
                <button type="submit">🔍</button>

                <!-- Suggestions -->
                <ul class="search-results" id="searchResults"></ul>
            </form>
        </div>

        <!-- Mobile Menu Toggle -->
        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="hamburger">
            <span></span><span></span><span></span>
        </label>

        <!-- Right Nav Links -->
        <ul class="nav-links">
            <li><a href="{{ route('user.dashboard') }}">Home</a></li>
            <li><a href="{{ route('cart.index') }}">Cart</a></li>
            <li><a href="{{ route('order.index') }}">Orders</a></li>

            <li class="dropdown">
                <a href="/user/profile">Profile</a>
                <ul class="dropdown-menu">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="logout-button">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</header>