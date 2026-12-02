<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel portofolio (karya/proyek).
 * Kolom "image" hanya menyimpan path file di storage publik, bukan isi gambarnya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->string('client', 150)->nullable();
            $table->string('role', 150)->nullable();
            $table->string('category', 50)->default('branding');   // branding | uiux | graphic | web | motion
            $table->string('summary', 500);
            $table->text('description');
            $table->string('image')->nullable();                     // cover, mis. portfolios/abc.webp
            $table->string('color', 20)->default('yellow');          // warna jalur untuk poster/aksen
            $table->string('variant', 20)->default('rings');         // pola poster bila tidak ada gambar
            $table->boolean('is_featured')->default(false);          // tampil di Beranda
            $table->date('published_at');
            $table->timestamps();

            $table->index('published_at');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
