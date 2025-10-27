<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('riders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique(); // assuming you use users table
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->enum('vehicle', ['bike', 'car', 'scooter']);
            //adress details
            $table->string('house_name')->nullable();
            $table->string('building_name/society')->nullable();
            $table->string('area')->nullable();
            $table->string('city');
            // Document uploads
            $table->string('id_document');      // file path
            $table->string('license_document'); // file path
            $table->string('vehicle_document'); // file path

            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->enum('availability', ['available', 'on_delivery', 'offline'])->default('available');
   
            // Foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riders');
    }
};
?>