<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('register_restaurants', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained();
            $table->string("owner_name");
            $table->string("rest_name");
            $table->string("mobile_no");
            $table->string("rest_mobile_no");
            $table->foreignId("adress_id")->constrained();
            $table->string("pan_no");
            $table->string("fssai_no");
            $table->string("gst_no")->nullable(true);
            $table->string("fssai_doc");
            $table->string("pan_doc");
            $table->string("menu_img");
            $table->string("profile_img");
            $table->string("acc_no");
            $table->string("ifsc_no");
            $table->enum("verified",['rejected','verified','pending']);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         
        //Destroy Table
        Schema::table('register_restaurants',function (Blueprint $table){
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
             $table->dropForeign(['adress_id']);
            $table->dropColumn('adress_id');
        } );
        Schema::dropIfExists('register_restaurants');
    }
};
