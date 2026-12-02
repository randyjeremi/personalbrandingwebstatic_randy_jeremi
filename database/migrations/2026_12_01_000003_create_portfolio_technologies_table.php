<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel pivot many-to-many: satu portofolio punya banyak teknologi,
 * satu teknologi bisa dipakai banyak portofolio.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_technologies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technology_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['portfolio_id', 'technology_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_technologies');
    }
};
