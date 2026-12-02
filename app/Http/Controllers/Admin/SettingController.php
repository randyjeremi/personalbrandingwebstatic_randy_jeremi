<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\PortfolioRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pengaturan website: email kontak, foto profil, dan gambar banner tiap halaman.
 */
class SettingController extends Controller
{
    use ManagesUploads;

    public function edit(): View
    {
        return view('admin.settings.edit', ['images' => Setting::IMAGES]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = ['email' => ['required', 'email', 'max:150']];
        foreach (array_keys(Setting::IMAGES) as $key) {
            $rules[$key] = ['nullable', ...PortfolioRequest::IMAGE_RULES];
            $rules["remove_{$key}"] = ['boolean'];
        }

        $request->validate($rules, ['*.max' => 'Ukuran gambar maksimal 5MB.'], ['email' => 'email']);

        Setting::write('email', $request->input('email'));

        foreach (array_keys(Setting::IMAGES) as $key) {
            $old = Setting::read($key);

            if ($request->hasFile($key)) {
                Setting::write($key, $this->replaceUpload($request->file($key), 'settings', $old));
            } elseif ($request->boolean("remove_{$key}")) {
                $this->deleteUpload($old);
                Setting::write($key, null);
            }
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
