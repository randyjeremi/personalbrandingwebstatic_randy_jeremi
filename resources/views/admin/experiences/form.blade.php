@extends('layouts.admin')

@section('title', $experience->exists ? 'Edit pengalaman' : 'Tambah pengalaman')
@section('crumb', 'Admin / Tentang / Pengalaman')

@section('content')
    <form method="POST" action="{{ $experience->exists ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}" class="panel narrow">
        @csrf
        @if ($experience->exists) @method('PUT') @endif

        <div class="row-2">
            <x-admin.field name="title" label="Jabatan" required>
                <input type="text" id="title" name="title" value="{{ old('title', $experience->title) }}" required maxlength="150" placeholder="Graphic Designer">
            </x-admin.field>
            <x-admin.field name="organization" label="Perusahaan / organisasi" required>
                <input type="text" id="organization" name="organization" value="{{ old('organization', $experience->organization) }}" required maxlength="150">
            </x-admin.field>
        </div>

        <div class="row-2">
            <x-admin.field name="type" label="Jenis kerja" hint="Contoh: Full-time · On-site">
                <input type="text" id="type" name="type" value="{{ old('type', $experience->type) }}" maxlength="100">
            </x-admin.field>
            <x-admin.field name="period" label="Periode" required hint="Contoh: Jan 2025 — Sekarang">
                <input type="text" id="period" name="period" value="{{ old('period', $experience->period) }}" required maxlength="100">
            </x-admin.field>
        </div>

        <x-admin.field name="description" label="Deskripsi" hint="Satu baris = satu poin. Jika hanya satu baris, tampil sebagai paragraf.">
            <textarea id="description" name="description" rows="5">{{ old('description', $experience->description) }}</textarea>
        </x-admin.field>

        <x-admin.field name="tags" label="Skill / tag" hint="Pisahkan dengan koma.">
            <input type="text" id="tags" name="tags" value="{{ old('tags', implode(', ', $experience->tags ?? [])) }}" maxlength="500">
        </x-admin.field>

        <div class="row-2">
            <x-admin.field name="color" label="Warna titik" required>
                <x-admin.color-select :value="$experience->color" />
            </x-admin.field>
            <x-admin.field name="sort_order" label="Urutan tampil" required hint="Angka kecil tampil lebih dulu.">
                <input type="number" id="sort_order" name="sort_order" min="0" max="999" value="{{ old('sort_order', $experience->sort_order) }}" required>
            </x-admin.field>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.experiences.index') }}" class="btn btn--ghost">Batal</a>
            <button type="submit" class="btn btn--dark">Simpan</button>
        </div>
    </form>
@endsection
