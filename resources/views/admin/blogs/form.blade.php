@extends('layouts.admin')

@php $editing = $blog->exists; @endphp

@section('title', $editing ? 'Edit artikel' : 'Tulis artikel')
@section('crumb', 'Admin / Blog')

@section('actions')
    @if ($editing)
        <a href="{{ route('blog.show', $blog) }}" target="_blank" class="btn btn--ghost">Lihat di website ↗</a>
    @endif
@endsection

@section('content')
    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" class="form-grid">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="panel form-main">
            <x-admin.field name="title" label="Judul artikel" required>
                <input type="text" id="title" name="title" value="{{ old('title', $blog->title) }}" required maxlength="200">
            </x-admin.field>

            <x-admin.field name="slug" label="Slug (URL)" hint="Kosongkan agar dibuat otomatis dari judul.">
                <input type="text" id="slug" name="slug" value="{{ old('slug', $blog->slug) }}" maxlength="220">
            </x-admin.field>

            <x-admin.field name="excerpt" label="Ringkasan" required hint="Tampil di kartu daftar blog (maks. 500 karakter).">
                <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" required>{{ old('excerpt', $blog->excerpt) }}</textarea>
            </x-admin.field>

            <x-admin.field name="content" label="Isi artikel" required
                hint="Format: paragraf dipisah baris kosong · ## Subjudul · - poin daftar · > kutipan · **tebal** · [teks](https://link)">
                <textarea id="content" name="content" rows="18" required class="mono">{{ old('content', $blog->content) }}</textarea>
            </x-admin.field>
        </div>

        <div class="form-side">
            <div class="panel">
                <x-admin.field name="category_id" label="Kategori" required hint="Kelola kategori di menu Kategori.">
                    <select id="category_id" name="category_id" required>
                        <option value="">— Pilih kategori —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $blog->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </x-admin.field>

                <x-admin.field name="published_at" label="Tanggal publikasi" required hint="Tanggal di masa depan = artikel terjadwal (belum tampil di publik).">
                    <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $blog->published_at?->format('Y-m-d\TH:i')) }}" required>
                </x-admin.field>

                <x-admin.field name="read_time" label="Waktu baca (menit)" hint="Kosongkan untuk dihitung otomatis.">
                    <input type="number" id="read_time" name="read_time" min="1" max="120" value="{{ old('read_time', $blog->read_time) }}">
                </x-admin.field>
            </div>

            <div class="panel">
                <x-admin.image-input name="cover_image" label="Gambar sampul" :current="$blog->cover_path" remove-name="remove_cover" />

                <x-admin.field name="variant" label="Pola poster (jika tanpa sampul)" required>
                    <select id="variant" name="variant">
                        @foreach (['rings', 'bars', 'arrow', 'lines', 'dots'] as $variant)
                            <option value="{{ $variant }}" @selected(old('variant', $blog->variant) === $variant)>{{ ucfirst($variant) }}</option>
                        @endforeach
                    </select>
                </x-admin.field>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.blogs.index') }}" class="btn btn--ghost">Batal</a>
                <button type="submit" class="btn btn--dark">{{ $editing ? 'Simpan perubahan' : 'Terbitkan artikel' }}</button>
            </div>
        </div>
    </form>
@endsection
