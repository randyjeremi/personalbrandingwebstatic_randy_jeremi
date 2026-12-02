<?php

use App\Models\Setting;

/*
| Fungsi bantu global untuk Blade. Didaftarkan lewat "autoload.files" di composer.json.
*/

if (! function_exists('site_email')) {
    /** Email kontak (bisa diubah di Admin → Pengaturan). */
    function site_email(): string
    {
        return Setting::read('email') ?: config('site.email');
    }
}

if (! function_exists('site_image')) {
    /** Path gambar pengaturan (foto profil/banner) siap pakai di asset(), atau null. */
    function site_image(string $key): ?string
    {
        return Setting::image($key);
    }
}
