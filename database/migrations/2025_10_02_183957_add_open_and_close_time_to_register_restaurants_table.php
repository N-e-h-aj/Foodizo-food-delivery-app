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
        Schema::table('register_restaurants', function (Blueprint $table) {

            Schema::table('register_restaurants', function (Blueprint $table) {
                $table->time('open_time')->default('09:00')->after('verified');
                $table->time('close_time')->default('17:00')->after('open_time');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('register_restaurants', function (Blueprint $table) {
            Schema::table('register_restaurants', function (Blueprint $table) {
                $table->dropColumn(['open_time', 'close_time']);
            });
        });
    }
};
