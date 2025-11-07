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
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('original_title')->nullable();
            $table->longText('synopsis')->nullable();
            $table->year('year')->nullable();
            $table->unsignedInteger('runtime_minutes')->nullable();
            $table->string('country')->nullable();
            $table->json('languages')->nullable();
            $table->json('genres')->nullable();
            $table->string('imdb_id')->nullable()->unique();
            $table->string('tmdb_id')->nullable()->unique();
            $table->enum('status', ['draft', 'active', 'archived'])->default('draft');
            $table->string('rating_cert')->nullable();
            $table->string('trailer_url')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
