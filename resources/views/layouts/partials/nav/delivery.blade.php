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

            <ul class="nav-links">
                <li><a href="{{ Route('delivery.dashboard') }}">Home</a></li>
                @if ($rider === "verified")
                    <li><a href="{{ Route('deliveries.index') }}">Deliveries</a></li>
                    <li class="dropdown">
                        <a href="/delivery/profile">Profile </a>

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
                @else
                    <li>
                        <form action="{{route('logout')}}" method="post" onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                            @csrf
                            <input class="logout-button" type="submit" value="Logout">
                        </form>
                    </li>
                @endif
            </ul>
    </nav>
</header>