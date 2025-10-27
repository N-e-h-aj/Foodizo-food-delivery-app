@extends('layouts.base')

@section('title', 'Category page')

@section('content')
    <div class="table-container">

        {{-- Show success message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($categories->isNotEmpty())
            <table>
                <caption>
                   <button class="card-button"> <a href="{{ Route('category.create') }}">Add Category</a></button>

                </caption>
                
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Category Image</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                @if($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="Category Image" width="50">
                                @else
                                    No Image
                                @endif
                            </td>
                            <td>{{ $category->created_at->format('d-m-Y H:i') }}</td>
                            <td>{{ $category->updated_at->format('d-m-Y H:i') }}</td>
                            <td>
                                <a href="{{ route('category.edit', $category->id) }}" >Edit</a> |

                                <form action="{{ route('category.destroy', $category->id) }}" 
                                      method="POST" 
                                      style="display:inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <center>This table is empty.</center>
        @endif

    </div>
@endsection
