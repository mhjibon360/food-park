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
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->mediumText('title');
            $table->mediumText('slug')->nullable();
            $table->longText('details')->nullable();
            $table->longText('thumbnail')->nullable();
            $table->enum('status', ['active', 'deacative'])->default('active');
            $table->timestamps();
        });
        Schema::create('blog_posts_tags', function (Blueprint $table) {
            $table->id();
            $table->integer('blog_posts_id')->nullable();
            $table->integer('blog_tag_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
