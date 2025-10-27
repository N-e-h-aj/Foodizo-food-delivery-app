@extends('layouts.base')
@section('title', 'Restaurant Dashboard')

@section('content')
    <!-- Restaurant Header -->
    <section class="restaurant-hero">
        <h1>Welcome, {{ Auth::user()->name }}</h1>
        <p>Manage your restaurant, menus, and orders in one place 🍽️</p>
    </section>

    <!-- Quick Stats -->
    <section class="section dashboard-stats">
        <div class="grid three-col">
            <div class="card">
                <h3>Total Menus</h3>
                <p>{{ $menusCount ?? 0 }}</p>
            </div>
            <div class="card">
                <h3>Active Orders</h3>
                <p>{{ $activeOrders ?? 0 }}</p>
            </div>
            <div class="card">
                <h3>Completed Orders</h3>
                <p>{{ $completedOrders ?? 0 }}</p>
            </div>
        </div>
    </section>

    <!-- Recent Orders -->
    <section class="section">
        <h2>Recent Orders</h2>
        <table class="modern-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>₹{{ $order->total_amount }}</td>
                        <td>
                            <span class="status {{ strtolower($order->status) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No recent orders yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <!-- Quick Links -->
    <section class="section quick-links">
        <h2>Quick Actions</h2>
        <div class="grid three-col">
            <a href="menu" class="card link-card">
                <h3>Manage Menus</h3>
                <p>Create and update your restaurant menus.</p>
            </a>
            <a href="Orders" class="card link-card">
                <h3>View Orders</h3>
                <p>Check active and completed orders.</p>
            </a>
            <a href="profile" class="card link-card">
                <h3>Restaurant Profile</h3>
                <p>Update your restaurant details.</p>
            </a>
        </div>
    </section>
@endsection
