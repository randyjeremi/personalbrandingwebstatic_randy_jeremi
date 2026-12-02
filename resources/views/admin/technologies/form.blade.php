@extends('layouts.admin')

@section('title', $technology->exists ? 'Edit teknologi' : 'Tambah teknologi')
@section('crumb', 'Admin / Portofolio / Teknologi')

@section('content')
    <form method="POST" action="{{ $technology->exists ? route('admin.technologies.update', $technology) : route('admin.technologies.store') }}" class="panel narrow">
        @csrf
        @if ($technology->exists) @method('PUT') @endif

        <x-admin.field name="name" label="Nama teknologi / tools" required hint="Contoh: Figma, Laravel, Adobe Illustrator.">
            <input type="text" id="name" name="name" value="{{ old('name', $technology->name) }}" required maxlength="100" autofocus>
        </x-admin.field>

        <div class="form-actions">
            <a href="{{ route('admin.technologies.index') }}" class="btn btn--ghost">Batal</a>
            <button type="submit" class="btn btn--dark">Simpan</button>
        </div>
    </form>
@endsection
