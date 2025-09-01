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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('featured_image')->nullable();

            // SEO Fields
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->text('meta_keywords')->nullable();

            // Stats and Status
            $table->unsignedBigInteger('views')->default(0);
            $table->boolean('is_active')->default(true);

            // Author (optional for future use)
            $table->unsignedBigInteger('author_id')->nullable();

            $table->timestamps();

            // Indexes for better performance
            $table->index(['is_active', 'created_at']);
            $table->index('views');
            $table->index('slug');
            $table->fullText(['title', 'content', 'excerpt']); // For better search
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
