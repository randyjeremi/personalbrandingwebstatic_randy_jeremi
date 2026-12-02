<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pengalaman kerja yang tampil di halaman Tentang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);                    // jabatan
            $table->string('organization', 150);
            $table->string('type', 100)->nullable();         // Full-time · On-site, dsb.
            $table->string('period', 100);                   // Jan 2025 — Sekarang
            $table->text('description')->nullable();         // satu poin per baris
            $table->json('tags')->nullable();
            $table->string('color', 20)->default('blue');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
