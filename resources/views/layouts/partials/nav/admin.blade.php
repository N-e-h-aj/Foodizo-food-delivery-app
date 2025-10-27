<header class="header">
    <nav class="navbar">
        <div class="navbar-left">
            <div class="logo"> Foodizo</div>
        </div>
        <!-- Mobile Menu Toggle -->
        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="hamburger">
            <span></span><span></span><span></span>
        </label>

        <!-- Navigation links -->
        <ul class="nav-links">
            <li><a href="/admin/dashboard">Home</a></li>

            <li class="dropdown">
                <a href="/admin/restaurant">Restaurants</a>
                <ul class="dropdown-menu">
                    <li> <a href="{{ route('restaurant.create') }}">Register New Restaurant</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="{{ route('account.index') }}">Account ▾</a>
                <ul class="dropdown-menu">
                     <li><a href="{{ route('account.create') }}">Add New User</a></li>
                </ul>

            </li>
            <li class="dropdown">
                <a href="{{ route('riders.index') }}">Rider ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('riders.create') }}">Add New Rider</a></li>
                </ul>

            </li>

            <li class="dropdown">
                <a href="{{ route('category.all') }}">Category ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('category.create') }}">Add New Category</a>
                    </li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="{{ route('menu_item.index') }}">Menu Items ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('menu_item.create') }}">Add New Menu Items</a></li>
                </ul>

            </li>
            <li><a href={{ Route('allOrders.index') }}>Orders</a></li>
            <li><a href="/admin/contact">Contact</a></li>

            <li class="dropdown">
                <a href="/admin/profile">Profile </a>

                <ul class="dropdown-menu">
                    <li>
                        <form action="{{route('logout')}}" method="post" onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                            @csrf
                            <input class="logout-button" type="submit" value="Logout">
                        </form>
                    </li>
                </ul>
            </li>


        </ul>
        </div>
</header>