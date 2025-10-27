@extends('layouts.base')
@section('title','Accounts')
@section('content')
<div>
    <form method="GET" action="{{ route('restaurant.index') }}" style="margin-bottom: 20px;">
        <label for="status">Filter by Status:</label>
        <select name="status" id="status" onchange="this.form.submit()">
            <option value="">-- All --</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
    </form>

    @if ($registeredDatas->isNotEmpty())
    <div class="table-container">
        <table class="modern-table">
            <caption>
                @if (session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif
            </caption>
            <caption>
                   <button class="card-button"> <a style="text-decoration:none;color:black" href="{{Route('restaurant.create')}}">Register New Restaurant</a></button>

            </caption>
            <thead>
                <tr>
                    <th>#</th>
                    <th>User ID</th>
                    <th>Owner Name</th>
                    <th>Restaurant Name</th>
                    <th>Mobile No</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($registeredDatas as $registeredData)
                <tr>
                    <td>{{ $registeredData->id }}</td>
                    <td>{{ $registeredData->user_id }}</td>
                    <td>{{ $registeredData->owner_name }}</td>
                    <td>{{ $registeredData->rest_name }}</td>
                    <td>{{ $registeredData->mobile_no }}</td>
                    <td>{{ ucfirst($registeredData->verified) }}</td>
                    <td>{{ $registeredData->created_at }}</td>
                    <td>{{ $registeredData->updated_at }}</td>
                    <td>
                        <a href="{{ Route('restaurant.show',$registeredData->id) }}">View</a> |
                        <a href="{{ Route('restaurant.editStatus',$registeredData->id) }}">Change Status</a> |
                        <a href="{{ Route('restaurant.edit',$registeredData->id) }}">Edit</a> |
                        <form action="{{ Route('restaurant.destroy',[$registeredData->id,$registeredData->adress_id]) }}"
                              method="post" 
                              onsubmit="return confirm('Are You Sure You Want to Delete this ?')"
                              style="display:inline;">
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
        <center>This table is empty.</center>
    @endif
</div>
@endsection
