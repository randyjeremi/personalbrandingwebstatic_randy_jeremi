@extends('layouts.admin')

@section('title', $link->exists ? 'Edit kontak' : 'Tambah kontak')
@section('crumb', 'Admin / Kontak / Media sosial')

@section('content')
    <form method="POST" action="{{ $link->exists ? route('admin.social-links.update', $link) : route('admin.social-links.store') }}" class="panel narrow">
        @csrf
        @if ($link->exists) @method('PUT') @endif

        <div class="row-2">
            <x-admin.field name="name" label="Nama platform" required>
                <input type="text" id="name" name="name" value="{{ old('name', $link->name) }}" required maxlength="60" placeholder="Instagram">
            </x-admin.field>
            <x-admin.field name="handle" label="Username / handle">
                <input type="text" id="handle" name="handle" value="{{ old('handle', $link->handle) }}" maxlength="100" placeholder="@username">
            </x-admin.field>
        </div>

        <x-admin.field name="url" label="URL profil" required>
            <input type="url" id="url" name="url" value="{{ old('url', $link->url) }}" required maxlength="255" placeholder="https://">
        </x-admin.field>

        <div class="row-2">
            <x-admin.field name="letter" label="Huruf lencana" required hint="Maks. 3 karakter, mis: IG">
                <input type="text" id="letter" name="letter" value="{{ old('letter', $link->letter) }}" required maxlength="3">
            </x-admin.field>
            <x-admin.field name="sort_order" label="Urutan" required>
                <input type="number" id="sort_order" name="sort_order" min="0" max="999" value="{{ old('sort_order', $link->sort_order) }}" required>
            </x-admin.field>
        </div>

        <x-admin.field name="color" label="Warna lencana" required>
            <x-admin.color-select :value="$link->color" :colors="['yellow', 'orange', 'red', 'green', 'blue', 'pink', 'ink']" />
        </x-admin.field>

        <div class="form-actions">
            <a href="{{ route('admin.social-links.index') }}" class="btn btn--ghost">Batal</a>
            <button type="submit" class="btn btn--dark">Simpan</button>
        </div>
    </form>
@endsection
