@extends('layouts.base')
@section('title', 'Riders List')

@section('content')
    <div>
        <form method="GET" action="{{ route('riders.index') }}" style="margin-bottom: 20px;">
            <label for="status">Filter by Status:</label>
            <select name="status" id="status" onchange="this.form.submit()">
                <option value="">-- All --</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </form>

        <div class="table-container">
            <table>
                <caption>
                    <caption>
                        @if (session('message'))
                            <div class="alert-success">{{ session('message') }}</div>
                        @endif
                    </caption>
                </caption>
                <caption>
                    <button class="card-button">
                        <a href="{{ route('riders.create') }}">Register New Rider</a>
                    </button>
                </caption>

                @if ($riders->isNotEmpty())
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Vehicle</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riders as $rider)
                            <tr>
                                <td>{{ $rider->id }}</td>
                                <td>{{ $rider->user_id }}</td>
                                <td>{{ $rider->name }}</td>
                                <td>{{ $rider->email }}</td>
                                <td>{{ $rider->phone }}</td>
                                <td>{{ ucfirst($rider->vehicle) }}</td>
                                <td>{{ ucfirst($rider->status) }}</td>
                                <td>{{ $rider->created_at }}</td>
                                <td>{{ $rider->updated_at }}</td>
                                <td>
                                    <a href="{{ Route('riders.show', $rider->id) }}">View</a> |
                                    <a href="{{ Route('riders.edit', $rider->id) }}">Edit</a> |
                                    <a href="{{ Route('riders.editStatus', $rider->id) }}">Change Status</a> |
                                    <form action="{{ Route('riders.destroy', [$rider->id, $rider->adress_id]) }}" method="post"
                                        onsubmit="return confirm('Are You Sure You Want to Delete this ?')" style="display:inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="submit" class="danger-btn" value="Delete">
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                @else
                    <center>This table is empty.</center>
                @endif
            </table>
        </div>

    </div>
@endsection