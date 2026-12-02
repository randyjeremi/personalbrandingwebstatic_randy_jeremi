@extends('layouts.admin')

@section('title', $category->exists ? 'Edit kategori' : 'Tambah kategori')
@section('crumb', 'Admin / Blog / Kategori')

@section('content')
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="panel narrow">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <x-admin.field name="name" label="Nama kategori" required hint="Slug URL dibuat otomatis dari nama.">
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="100" autofocus>
        </x-admin.field>

        <x-admin.field name="color" label="Warna" required>
            <x-admin.color-select :value="$category->color" />
        </x-admin.field>

        <div class="form-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn btn--ghost">Batal</a>
            <button type="submit" class="btn btn--dark">Simpan</button>
        </div>
    </form>
@endsection
