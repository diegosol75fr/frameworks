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
        Schema::create('royalty_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('royalty_report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('film_id')->constrained()->cascadeOnDelete();
            $table->string('territory_code', 10);
            $table->string('media_type');
            $table->string('currency', 3);
            $table->decimal('gross_amount', 12, 2)->default(0);
            $table->decimal('fees_amount', 12, 2)->default(0);
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->unsignedInteger('transactions_count')->default(0);
            $table->string('platform_ref')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('royalty_lines');
    }
};
