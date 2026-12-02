@extends('layouts.admin')

@section('title', 'Pengaturan & banner')
@section('crumb', 'Admin / Pengaturan')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="stack-form">
        @csrf
        @method('PUT')

        <div class="panel narrow">
            <x-admin.field name="email" label="Email kontak" required hint="Tampil di halaman Kontak, menu, dan footer.">
                <input type="email" id="email" name="email" value="{{ old('email', site_email()) }}" required maxlength="150">
            </x-admin.field>
        </div>

        <div class="settings-grid">
            @foreach ($images as $key => $label)
                <div class="panel">
                    <x-admin.image-input :name="$key" :label="$label" :current="site_image($key)" :remove-name="'remove_'.$key" />
                </div>
            @endforeach
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--dark">Simpan pengaturan</button>
        </div>
    </form>
@endsection
