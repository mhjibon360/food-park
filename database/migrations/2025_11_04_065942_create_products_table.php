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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('chef_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->mediumText('title');
            $table->mediumText('slug')->nullable();
            $table->longText('thumbnail')->nullable();
            $table->string('price');
            $table->string('offer_price')->nullable();
            $table->mediumText('short_details')->nullable();
            $table->integer('quantity')->nullable();
            $table->longText('long_details')->nullable();
            $table->enum('daily_offer',['active','deactive'])->default('active');
            $table->enum('food_menu',['active','deactive'])->default('active');
            $table->enum('status',['active','deactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
