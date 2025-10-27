<header class="header">
  <nav class="navbar">
    <div class="navbar-left">
      <div class="logo"> Foodizo</div>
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
    <ul class="nav-links">
      <li><a href="/restaurant/dashboard">Home</a></li>
     

      @if ($restaurant === 'verified')
        <li><a href="{{ route('restOrder.view') }}">Orders</a></li>
        <li><a href="/restaurant/menu">Menu</a></li>
      @endif
      <li class="dropdown">
        <a href="/restaurant/profile">Profile</a>
      </li>
      <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="logout-button">Logout</button>
            </form>
          </li>
      </div>
  </nav>
</header>
<script>
  checkNewOrders()

</script>