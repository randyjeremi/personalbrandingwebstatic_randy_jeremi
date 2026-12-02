@extends('layouts.admin')

@section('title', 'Ganti password')
@section('crumb', 'Admin / Akun')

@section('content')
    <form method="POST" action="{{ route('admin.password.update') }}" class="panel narrow">
        @csrf
        @method('PUT')

        <p class="field__hint">Login sebagai <strong>{{ auth()->user()->email }}</strong>. Setelah password diganti, perangkat lain yang masih login akan otomatis keluar.</p>

        <x-admin.field name="current_password" label="Password lama" required>
            <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
        </x-admin.field>

        <x-admin.field name="password" label="Password baru" required hint="Minimal 8 karakter, berisi huruf dan angka.">
            <input type="password" id="password" name="password" required autocomplete="new-password" minlength="8">
        </x-admin.field>

        <x-admin.field name="password_confirmation" label="Ulangi password baru" required>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" minlength="8">
        </x-admin.field>

        <div class="form-actions">
            <button type="submit" class="btn btn--dark">Simpan password baru</button>
        </div>
    </form>
@endsection
