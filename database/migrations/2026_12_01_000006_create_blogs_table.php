<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Artikel blog. Setiap artikel milik satu kategori (many-to-one).
 * Kategori tidak bisa dihapus selama masih dipakai artikel (restrictOnDelete).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('excerpt', 500);
            $table->longText('content');                         // format Markdown sederhana
            $table->string('cover_image')->nullable();           // path file di storage publik
            $table->string('variant', 20)->default('dots');      // pola poster bila tidak ada sampul
            $table->unsignedSmallInteger('read_time')->default(3);
            $table->dateTime('published_at');
            $table->timestamps();

            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
