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
        Schema::create('rights_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->string('territory_code', 10);
            $table->string('media_type'); // TVOD, EST, SVOD, etc.
            $table->string('language')->nullable();
            $table->date('window_start');
            $table->date('window_end');
            $table->json('holdbacks')->nullable();
            $table->foreignId('price_tier_id')->nullable()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rights_grants');
    }
};
