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
        Schema::create('beans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama_kopi', 150);
            $table->string('roastery', 150);
            $table->string('origin', 150)->nullable();
            $table->string('proses', 100)->nullable();
            $table->string('roast_level', 50)->default('Medium');
            $table->date('roast_date');
            $table->decimal('berat_awal_gram', 8, 2);
            $table->decimal('sisa_gram', 8, 2)->default(0);
            $table->enum('status', ['aktif', 'habis'])->default('aktif');
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('roast_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beans');
    }
};
