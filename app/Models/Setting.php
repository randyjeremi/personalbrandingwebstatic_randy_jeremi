<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Pengaturan website (key-value). Contoh: Setting::read('email').
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Daftar pengaturan gambar yang bisa diganti dari halaman admin. */
    public const IMAGES = [
        'profile_photo' => 'Foto profil (avatar)',
        'home_banner' => 'Banner Beranda',
        'about_banner' => 'Banner halaman Tentang',
        'portfolio_banner' => 'Banner halaman Portofolio',
        'blog_banner' => 'Banner halaman Blog',
        'contact_banner' => 'Banner halaman Kontak',
    ];

    /** Cache sederhana per request supaya tidak query berulang. */
    private static ?array $cache = null;

    public static function read(string $key, mixed $default = null): mixed
    {
        if (self::$cache === null) {
            try {
                self::$cache = Schema::hasTable('settings') ? self::query()->pluck('value', 'key')->all() : [];
            } catch (\Throwable) {
                self::$cache = [];   // database belum siap: pakai nilai bawaan
            }
        }

        return self::$cache[$key] ?? $default;
    }

    public static function write(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        self::$cache = null;
    }

    /** Path gambar siap pakai di asset(), atau null. */
    public static function image(string $key): ?string
    {
        $path = self::read($key);

        return $path ? 'storage/'.$path : null;
    }
}
