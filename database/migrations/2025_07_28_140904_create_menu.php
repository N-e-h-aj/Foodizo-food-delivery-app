<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id');
            $table->foreignId('rest_id')->constrained('register_restaurants')
                ->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('description');
            $table->enum('cuisine', ['south-indian','punjabi','rajasthani','kashmiri','gujarati','maharashtrian','italian','american','other'])->default('other');
            $table->enum('course', ['starters','curries','breads','salad','rice','drinks','other'])->default('other');
            $table->integer('price');
            $table->string('image_url');
            $table->boolean('is_available');
            $table->boolean('is_veg');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }

};
