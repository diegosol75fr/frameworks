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
        Schema::create('film_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('film_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('cut_length')->nullable();
            $table->string('aspect_ratio')->nullable();
            $table->string('resolution')->nullable();
            $table->json('audio_formats')->nullable();
            $table->json('subtitles')->nullable();
            $table->json('delivery_spec')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('film_versions');
    }
};
