@extends('layouts.base')
@section('title','Edit Menu Page')
@section('content')

<div class="modern-form-wrapper">
    <div class="form-panel">
        <form method="POST" enctype="multipart/form-data" action="{{ route('menu_item.update',$menu->id) }}" class="modern-form">
        @method('PUT')    
        @csrf
            <h2 class="modern-title">Edit Menu Item</h2>

            <!-- Restaurant Selection -->
            <div class="input-wrapper">
                <select name="restaurant_id" class="modern-input">
                    @foreach ($registers as $register)
                        <option value="{{ $register->id }}" {{ $menu->rest_id == $register->id ? 'selected' : '' }}>
                            {{ $register->owner_name }}
                        </option>
                    @endforeach
                </select>
                <label for="restaurant_id" class="floating-label">Select Restaurant</label>
                @error('restaurant_id') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <!-- Item Name -->
            <div class="input-wrapper">
                <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}" class="modern-input" required />
                <label for="name" class="floating-label">Item Name</label>
                @error('name') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <!-- Description -->
            <div class="input-wrapper">
                <input type="text" id="description" name="description" value="{{ old('description', $menu->description) }}" class="modern-input" required />
                <label for="description" class="floating-label">Description</label>
                @error('description') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <!-- Price -->
            <div class="input-wrapper">
                <input type="text" id="price" name="price" value="{{ old('price', $menu->price) }}" class="modern-input" required />
                <label for="price" class="floating-label">Price</label>
                @error('price') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <!-- Image Upload -->
            <div class="input-wrapper">
                <input type="file" id="img" name="img" class="modern-input" />
                <label for="img" class="floating-label">Upload Image</label>
                @error('img') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <!-- Category Selection -->
            <div class="input-wrapper">
                <select name="category_id" class="modern-input">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $menu->category_id == $category->id ? 'selected' : '' }}>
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
                        <option value="{{ $cuisine }}" {{ old('cuisine', $menu->cuisine) == $cuisine ? 'selected' : '' }}>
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
                        <option value="{{ $course }}" {{ old('course', $menu->course) == $course ? 'selected' : '' }}>
                            {{ ucfirst($course) }}
                        </option>
                    @endforeach
                </select>
                <label for="course" class="floating-label">Course</label>
                @error('course') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <!-- Veg -->
            <div class="input-wrapper">
                 <div class="modern-input">
                <input type="radio" id="veg" name="veg" value="1" {{ $menu->is_veg===1 ? "checked":""}} required/>Yes
                <input type="radio" id="veg" name="veg" value="0" required {{ $menu->is_veg ===0? "checked":""}}/>No
                </div>
                <label for="veg" class="floating-label">Is Veg</label>
                @error('veg') <span class="error-msg">{{ $message }}</span> @enderror
            </div>
            
            <div class="input-wrapper">
                <div class="modern-input">
                <input type="radio" id="avail" name="avail" value="1" required {{ $menu->is_available ===1? "checked":""}} />Yes
                <input type="radio" id="avail" name="avail" value="0" required {{ $menu->is_available ===0? "checked":""}}/>No
                <label for="veg" class="floating-label">Is Available</label>
                @error('avail') <span class="error-msg">{{ $message }}</span> @enderror
            </div></div>

            <button type="submit" class="modern-submit">Update</button>
        </form>
    </div>
</div>

@endsection
