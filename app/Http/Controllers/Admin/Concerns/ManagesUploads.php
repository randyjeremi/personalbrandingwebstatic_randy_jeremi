<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Bantuan upload gambar ke storage publik (storage/app/public → /storage).
 * Database hanya menyimpan path file-nya, misalnya "portfolios/abc123.webp".
 */
trait ManagesUploads
{
    /**
     * Simpan file baru dan hapus file lama (jika ada) supaya tidak menumpuk.
     * Jika tidak ada file baru, path lama dikembalikan apa adanya.
     */
    protected function replaceUpload(?UploadedFile $file, string $folder, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $path = $file->store($folder, 'public');
        $this->deleteUpload($oldPath);

        return $path;
    }

    protected function deleteUpload(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Buat slug unik dari teks. Contoh: "Logo Kopi" → "logo-kopi", lalu "logo-kopi-2" jika sudah dipakai.
     *
     * @param  class-string<Model>  $model
     */
    protected function uniqueSlug(string $model, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: Str::lower(Str::random(8));
        $slug = $base;
        $i = 2;

        while ($model::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
