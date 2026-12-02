<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::write('email', 'randyjestepe06@gmail.com');

        // Foto profil awal disalin ke storage publik supaya bisa diganti dari admin.
        $photo = public_path('images/profile.jpg');
        if (File::exists($photo)) {
            Storage::disk('public')->put('settings/profile.jpg', File::get($photo));
            Setting::write('profile_photo', 'settings/profile.jpg');
        }

        // Banner halaman dikosongkan dulu; bisa diunggah dari Admin → Pengaturan.
        foreach (array_keys(Setting::IMAGES) as $key) {
            if ($key !== 'profile_photo') {
                Setting::write($key, null);
            }
        }
    }
}
