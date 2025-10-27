@extends('layouts.base')
@section('title','Menu Page')
@section('content')
<div class="modern-form-wrapper">
    <div class="form-panel">
        <form method="POST" enctype="multipart/form-data" action="{{ route('menu.update',request('menu')) }}" class="modern-form">
            @csrf
            @method('patch')
            <h2 class="modern-title">Add Menu Item</h2>

            <div class="input-wrapper">
                <input type="text" id="name" name="name" value="{{ $menu_item->name }}" class="modern-input" required />
                <label for="name" class="floating-label">Item Name</label>
                @error('name') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <input type="text" id="description" name="description" value="{{ $menu_item->description }}" class="modern-input" required />
                <label for="description" class="floating-label">Description</label>
                @error('description') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <input type="text" id="price" name="price" class="modern-input" value="{{ $menu_item->price }}" required />
                <label for="price" class="floating-label">Price</label>
                @error('price') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <input type="file" id="img" name="img" class="modern-input" value="{{ $menu_item->img_url }}"/>
                <label for="img" class="floating-label">Upload Image</label>
                @error('img') <span class="error-msg">{{ $message }}</span> @enderror
                <img src="{{ asset("storage/".$menu_item->image_url) }}" alt="food-image" width="100px">
            </div>            <!-- Category Selection -->
            <div class="input-wrapper">
                <select name="category_id" class="modern-input">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $menu_item->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <label for="category_id" class="floating-label">Select Category</label>
                @error('category_id') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <!-- Cuisine -->
            <div class="input-wrapper">
                <select name="cuisine" class="modern-input" required>
                    @foreach(['south-indian','gujarati','punjabi','rajasthani','kashmiri','gujarati','maharashtrian','italian','american','other'] as $cuisine)
                        <option value="{{ $cuisine }}" {{ old('cuisine', $menu_item->cuisine) == $cuisine ? 'selected' : '' }}>
                            {{ ucfirst($cuisine) }}
                        </option>
                    @endforeach
                </select>
                <label for="cuisine" class="floating-label">Cuisine</label>
                @error('cuisine') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <!-- Course -->
            <div class="input-wrapper">
                <select name="course" class="modern-input" required>
                    @foreach(['starters','curries','breads','salad','rice','drinks','other'] as $course)
                        <option value="{{ $course }}" {{ old('course', $menu_item->course) == $course ? 'selected' : '' }}>
                            {{ ucfirst($course) }}
                        </option>
                    @endforeach
                </select>
                <label for="course" class="floating-label">Course</label>
                @error('course') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                 <div class="modern-input">
                <input type="radio" id="veg" name="veg" value="1" {{ $menu_item->is_veg ===1 ? "checked":""}} required/>Yes
                <input type="radio" id="veg" name="veg" value="0" required {{ $menu_item->is_veg  ===0? "checked":""}}/>No
                </div>
                <label for="veg" class="floating-label">Is Veg</label>
                @error('veg') <span class="error-msg">{{ $message }}</span> @enderror
            </div>
            
            <div class="input-wrapper">
                <div class="modern-input">
                <input type="radio" id="avail" name="avail" value="1" required {{ $menu_item->is_available ===1? "checked":""}} />Yes
                <input type="radio" id="avail" name="avail" value="0" required {{ $menu_item->is_available ===0? "checked":""}}/>No
                <label for="veg" class="floating-label">Is Available</label>
                @error('avail') <span class="error-msg">{{ $message }}</span> @enderror
            </div></div>
            <button type="submit" class="modern-submit">UPDATE</button>

            <p class="login-link">Already have an account? <a href="{{ url('login') }}">Login here</a></p>
        </form>
    </div>
</div>

@endsection