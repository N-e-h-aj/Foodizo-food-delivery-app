@extends('layouts.base')
@section('content')
    <div>
        <form method="GET" action="{{ route('account.index') }}" style="margin-bottom: 20px;">
            <label for="type">Filter by Type:</label>
            <select name="type" id="type" onchange="this.form.submit()">
                <option value="">-- All --</option>
                <option value="restaurant" {{ request('type') == 'restaurant' ? 'selected' : '' }}>Restaurant</option>
                <option value="delivery" {{ request('type') == 'delivery' ? 'selected' : '' }}>Delivery boy</option>
                <option value="admin" {{ request('type') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="user" {{ request('type') == 'user' ? 'selected' : '' }}>User</option>
            </select>
        </form>
        @if (isset($users))

            <div class="table-container">
                <table>
                    <caption>
                        <caption>
                            @if (session('success'))
                                <div class="alert-success">{{ session('success') }}</div>
                            @endif
                        </caption>
                    </caption>
                    <caption>
                        <button class="card-button"> <a href="{{ Route('account.create') }}">Add New User</a></button>

                    </caption>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User Name</th>
                            <th>Type</th>
                            <th>Email</th>
                            <th>Email Verified At</th>
                            <th>Created At</th>
                            <th>updated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>




                        @foreach ($users as $user)


                            <tr>
                                <td>{{$user->id}}</td>
                                <td>{{$user->name}}</td>
                                <td>{{$user->type}}</td>
                                <td>{{$user->email}}</td>
                                <td>{{$user->email_verified_at ?? "Not Verified"}}</td>
                                <td>{{$user->created_at}}</td>
                                <td>{{$user->updated_at}}</td>
                                <td><a href="{{ Route("account.edit", $user->id) }}"> Edit </a> |
                                    <form action="{{ Route("account.destroy", $user->id) }}"
                                        onsubmit="return confirm('Are You Sure ?')" method="post">
                                        @csrf
                                        @method('delete')
                                        <input type="Submit" class="danger-btn" value="Delete">
                                </td>
                                </form>
                            </tr>

                        @endforeach
                    </tbody>
                </table>

        @else
                You Dont Have A Data Click Here To ADD
            @endif

            <table></table>
        </div>
@endsection