@extends('layouts.base')

@section('title', 'Admin Dashboard')
@section('content')
    <!-- Dashboard Header -->
    <section class="admin-hero">
        <h1>Welcome, {{ Auth::user()->name }}</h1>
        <p>Here’s what’s happening with Foodizo today 🚀</p>
    </section>

    <!-- Quick Stats -->
    <section class="section dashboard-stats">
        <div class="grid four-col">
            <div class="card">
                <h3>Total Restaurants</h3>
                <p>{{ $restaurantsCount ?? 0 }}</p>
            </div>
            <div class="card">
                <h3>Total Categories</h3>
                <p>{{ $categoriesCount ?? 0 }}</p>
            </div>
            <div class="card">
                <h3>Total Menus</h3>
                <p>{{ $menusCount ?? 0 }}</p>
            </div>
            <div class="card">
                <h3>Total Users</h3>
                <p>{{ $usersCount ?? 0 }}</p>
            </div>
        </div>
    </section>

    <!-- Recent Orders -->
    <section class="section">
        <h2>Recent Orders</h2>
        <table class="modern-table">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>User</th>
            <th>Items (with Restaurant)</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($recentOrders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user?->name ?? 'Guest User' }}</td>
                <td>
                   <ul>
                @foreach ($order->orderItems as $item)
                    <li>
                        {{ $item->menuItem?->name ?? 'Unknown Item' }}
                        (from {{ $item->restaurant?->rest_name ?? 'N/A' }}) 
                        x {{ $item->quantity }}
                        — ₹{{ $item->price }}
                    </li>
                @endforeach
            </ul>
        </td>
        <td>{{ $order->total_amount }}</td>
        <td>{{ $order->status }}</td>
        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">No recent orders found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

    </section>

    <!-- Quick Links -->
    <section class="section quick-links">
        <h2>Quick Actions</h2>
        <div class="grid three-col">
            <a href="{{ route('restaurant.index') }}" class="card link-card">
                <h3>Manage Restaurants</h3>
                <p>Add, update, or remove restaurants.</p>
            </a>
            <a href="{{ route('category.all') }}" class="card link-card">
                <h3>Manage Categories</h3>
                <p>Organize food categories for menus.</p>
            </a>
            <a href="{{ route('menu_item.index') }}" class="card link-card">
                <h3>Manage Menus</h3>
                <p>Create and update restaurant menus.</p>
            </a>
        </div>
    </section>
@endsection
