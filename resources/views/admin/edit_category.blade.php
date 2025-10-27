@extends('layouts.base')

@section('title', 'Edit Category')

@section('content')

        {{-- Show validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Update form --}}
        <div class="modern-form-wrapper">
    <div class="form-panel">
        <form action="{{ route('category.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="modern-form">
            @csrf
            @method('PUT')
<h2 class="modern-title">Edit Category</h2>

            <div class="input-wrapper">
                <label for="name" class="floating-label">Category Name</label>
                 <input type="text" name="name" id="name" 
                   class="modern-input"    value="{{ old('name', $category->name) }}" required>

            </div>

            <div class="input-wrapper">
                <label for="image" class="floating-label">Category Image</label>
                
                <input class="modern-input" type="file" name="image" value="{{$category->image}}" id="image" accept="image/*">
               @if ($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}"  alt="Category Image" width="100"><br><br>
                @endif
            </div>

            <button type="submit" class="modern-submit">Update</button>
            <a href="{{ route('category.all') }}" class="btn btn-secondary">Click Here to Go Back</a>
        </form>
    </div>
@endsection
