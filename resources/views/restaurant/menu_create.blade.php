@extends('layouts.base')
@section('title', 'Menu Page')
@section('content')
    <div class="modern-form-wrapper">
        <div class="form-panel">
            <form method="POST" enctype="multipart/form-data" action="{{ route('menu.store') }}" class="modern-form">
                @csrf

                <h2 class="modern-title">Add Menu Item</h2>

                <div class="input-wrapper">
                    <input type="text" id="name" name="name" class="modern-input" required />
                    <label for="name" class="floating-label">Item Name</label>
                    @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-wrapper">
                    <input type="text" id="description" name="description" class="modern-input" required />
                    <label for="description" class="floating-label">Description</label>
                    @error('description') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-wrapper">
                    <input type="text" id="price" name="price" class="modern-input" required />
                    <label for="price" class="floating-label">Price</label>
                    @error('price') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-wrapper">
                    <input type="file" id="img" name="img" class="modern-input" required />
                    <label for="img" class="floating-label">Upload Image</label>
                    @error('img') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="input-wrapper">
                    <select name="cuisine" class="modern-input" required>
                        @foreach(['south-indian', 'gujarati', 'punjabi', 'rajasthani', 'kashmiri', 'gujarati', 'maharashtrian', 'italian', 'american', 'other'] as $cuisine)
                            <option value="{{ $cuisine }}" {{ old('cuisine', $menuItem->cuisine ?? '') == $cuisine ? 'selected' : '' }}>
                                {{ ucfirst($cuisine) }}
                            </option>
                        @endforeach
                    </select>
                     <label for="cuisine" class="floating-label">Cuisine</label>
                        @error('cuisine') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <select name="course" class="modern-input" required>
                            @foreach(['starters', 'curries', 'breads', 'salad', 'rice', 'drinks', 'other'] as $course)
                                <option value="{{ $course }}" {{ old('course', $menuItem->course ?? '') == $course ? 'selected' : '' }}>
                                    {{ ucfirst($course) }}
                                </option>
                            @endforeach
                        </select>
                        <label for="course" class="floating-label">Course</label>
                        @error('course') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <!-- Category Selection -->
                    <div class="input-wrapper">
                        <select name="category_id" class="modern-input">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <label for="category_id" class="floating-label">Select Category</label>
                        @error('category_id') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <div class="modern-input">
                            <input type="radio" id="veg" name="veg" value="1" required />Yes
                            <input type="radio" id="veg" name="veg" value="0" required />No
                        </div>
                        <label for="veg" class="floating-label">Is Veg</label>
                        @error('veg') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-wrapper">
                        <div class="modern-input">

                            <input type="radio" id="avail" name="avail" value="1" required />Yes
                            <input type="radio" id="avail" name="avail" value="0" required />No
                        </div>
                        <label for="veg" class="floating-label">Is Available</label>
                        @error('avail') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="modern-submit">Add</button>

            </form>
        </div>
    </div>

@endsection