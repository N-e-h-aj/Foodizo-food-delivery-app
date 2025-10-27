@extends('layouts.base')

@section('title', 'All Orders')

@section('content')
    <div>
        <form method="GET" action="{{ route('allOrders.index') }}" style="margin-bottom: 20px;">
            <label for="status">Filter by Status:</label>
            <select name="status" id="status" onchange="this.form.submit()">
                <option value="">-- All --</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </form>

        @if ($Orders->isNotEmpty())
            <div class="table-container">
                <table class="modern-table">
                    <caption>
                        @if (session('success'))
                            <div class="alert-success">{{ session('success') }}</div>
                        @endif
                    </caption>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Mobile</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->user?->name ?? 'Guest User' }}</td>
                                <td>{{ $order->phone_no ?? 'N/A' }}</td>
                                <td>
                                    <ul>
                                        @foreach ($order->orderItems as $item)
                                            <li>{{ $item->menuItem?->name ?? 'Unknown Item' }} (x{{ $item->quantity }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <span class="status-badge {{ strtolower($order->status) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at }}</td>
                                <td>{{ $order->updated_at }}</td>
                                <td>
                                    <a href="{{ route('allOrders.show', $order->id) }}">View</a> |
                                    <a href="{{ route('allOrders.edit', $order->id) }}">Edit</a> |
                                    <form action="{{ route('allOrders.destroy', $order->id) }}" method="post"
                                        onsubmit="return confirm('Are you sure?')" style="display:inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="submit" class="danger-btn" value="Delete">
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <center>No orders available.</center>
        @endif
    </div>
@endsection