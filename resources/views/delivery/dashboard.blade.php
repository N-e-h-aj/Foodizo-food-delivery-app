@extends('layouts.base')
@section('title', 'Delivery Dashboard')

@section('content')
    <!-- Delivery Header -->
    <section class="delivery-hero">
        <h1>Welcome, {{ Auth::user()->name }}</h1>
        <p>Track your deliveries, earnings, and performance 🚴💨</p>
    </section>

    <section class="section delivery-status">
        <h1>Online Status</h1>
        <P>Your online status will be shown to restaurants so that you can receive order.</P>
        <form action="{{ route('delivery.toggleStatus') }}" method="POST">
            @csrf
            <label class="switch">
                <input type="checkbox" name="is_online" onchange="this.form.submit()" {{ $delivery->availability != "offline" ? 'checked' : '' }}>
                <span class="slider round"></span>
            </label>
            
            <span>{{ $delivery->availability != "offline" ? 'Online' : 'Offline' }}</span>
        </form>
    </section>

    <!-- Quick Stats -->
    <section class="section dashboard-stats">
        <div class="grid three-col">
            <div class="card">
                <h3>Active Deliveries</h3>
                <p>{{ $activeDeliveries ?? 0 }}</p>
            </div>
            <div class="card">
                <h3>Completed Deliveries</h3>
                <p>{{ $completedToday ?? 0 }}</p>
            </div>

        </div>
    </section>

    <!-- Recent Deliveries -->
    <section class="section">
        <h2>Recent Deliveries</h2>
        <table class="modern-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Mobile No</th>
                    <th>Adress</th>
                    <th>Status</th>
                    <th>Delivered At</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentDeliveries as $delivery)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $delivery->id }}</td>
                        <td>{{ $delivery->user->name }}</td>
                        <td>{{ $delivery->phone_no }}</td>
                        <td>
                            <ul>
                                <li>{{ $delivery->delivery_address }}</li>
                                <li><b>City : </b>{{ $delivery->city }}</li>
                                <li><b>State : </b>{{ $delivery->state }}</li>

                            </ul>
                        </td>

                        <!-- <td>
                                    <ul>
                                    @foreach ($delivery->orderItems as $orderItem)
                                        <li>{{ $orderItem->id }}</li>

                                    @endforeach
                                    </ul>
                                </td> -->

                        <td>
                            <span class="status {{ strtolower($delivery->status) }}">
                                {{ ucfirst($delivery->status) }}
                            </span>
                        </td>
                        <td>
                            @if($delivery->updated_at)
                                {{ $delivery->updated_at->format('d M Y, H:i') }}
                            @else
                                Pending
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No recent deliveries yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <!-- Quick Links -->
    <section class="section quick-links">
        <h2>Quick Actions</h2>
        <div class="grid three-col">
            <a href="{{ Route('deliveries.index') }}" class="card link-card">
                <h3>View Assigned Deliveries</h3>
                <p>Check which orders you need to deliver right now.</p>
            </a>
            <a href="{{ Route('delivery.available') }}" class="card link-card">
                <h3>Update Availability</h3>
                <p>Set yourself as available/unavailable for deliveries.</p>
            </a>
            <a href="/delivery/profile" class="card link-card">
                <h3>Profile & Settings</h3>
                <p>Update your details and preferences.</p>
            </a>
        </div>
    </section>
@endsection