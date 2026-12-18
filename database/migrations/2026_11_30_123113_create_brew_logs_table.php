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
        Schema::create('brew_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bean_id')->constrained('beans')->cascadeOnDelete();
            $table->string('alat_seduh', 100);
            $table->string('grind_size', 100);
            $table->decimal('dose_gram', 6, 2);
            $table->decimal('yield_gram', 7, 2);
            $table->unsignedInteger('waktu_detik');
            $table->decimal('suhu_air', 4, 1)->nullable();
            $table->text('tasting_notes')->nullable();
            $table->unsignedTinyInteger('rating')->default(3);
            $table->boolean('is_favorite')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_favorite']);
            $table->index(['bean_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brew_logs');
    }
};
