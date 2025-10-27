@extends('layouts.base')

@section('content')
    <div class="container">

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-container">
            <table>
                <caption>

                    <a href="{{ route('menu_item.create') }}" class="card-button"><button class="card-button"> Add New Item
                        </button></a>

                </caption>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Restaurant</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Cuisine</th>
                        <th>Course</th>
                        <th>Price</th>
                        <th>Available</th>
                        <th>Veg</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->rest_id ?? '-' }}</td>
                            <td>{{ $item->name }}</td>
                            <td><img src="{{ asset("Storage/".$item->image_url)  }}" width="100px" alt=""></td>
                            <td>{{ ucfirst($item->cuisine) }}</td>
                            <td>{{ ucfirst($item->course) }}</td>
                            <td>₹{{ $item->price }}</td>
                            <td>{{ $item->is_available ? 'Yes' : 'No' }}</td>
                            <td>{{ $item->is_veg ? 'Veg' : 'Non-Veg' }}</td>
                            <td>
                                <a href="{{ route('menu_item.show', $item) }}" class="btn-info">View </a>|
                                <a href="{{ route('menu_item.edit', $item->id) }}" class="">Edit</a>
                                <form action="{{ route('menu_item.destroy', $item) }}" method="POST" class="inline-form"
                                    onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No menu items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
</div>
    </div>
@endsection