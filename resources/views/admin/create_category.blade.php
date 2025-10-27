@extends('layouts.base')
@section('content')
@if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

<div class="form-panel">
    <form method="POST" enctype="multipart/form-data" action="{{ route('category.store') }}" class="modern-form" >
        @csrf
        <!-- Name -->
        <h2 class="modern-title">Create Category</h2>

        <div class="input-wrapper">
            <input id="name" type="text" name="name" class="modern-input" required autofocus autocomplete="name" />
            <label for="name" class="floating-label">Name</label>
                @error('name') <span class="error-msg">{{ $message }}</span> @enderror
        
        </div>
        <div class="input-wrapper">
            <input id="img" type="file" name="img" class="modern-input" required />
            <label for="img" class="floating-label">Category Image</label>
                @error('img') <span class="error-msg">{{ $message }}</span> @enderror
        
        </div>
        <button type="submit" class="modern-submit">ADD </button>

            
    </form>
    </div>

@endsection