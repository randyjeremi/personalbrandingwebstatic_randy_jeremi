<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Ganti password admin. Setelah diganti, sesi login di perangkat lain otomatis keluar.
 */
class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('admin.password');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Password lama salah.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ], [
            'current_password' => 'password lama',
            'password' => 'password baru',
        ]);

        $user = $request->user();
        $user->forceFill(['password' => $request->input('password')])->save();   // otomatis di-hash (cast "hashed")

        // Keluarkan sesi lain yang mungkin masih login dengan password lama.
        Auth::logoutOtherDevices($request->input('password'));

        return redirect()->route('admin.password.edit')->with('success', 'Password berhasil diganti.');
    }
}
