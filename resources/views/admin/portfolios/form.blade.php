@extends('layouts.admin')

@php $editing = $portfolio->exists; @endphp

@section('title', $editing ? 'Edit portofolio' : 'Tambah portofolio')
@section('crumb', 'Admin / Portofolio')

@section('actions')
    @if ($editing)
        <a href="{{ route('portfolio.show', $portfolio) }}" target="_blank" class="btn btn--ghost">Lihat di website ↗</a>
    @endif
@endsection

@section('content')
    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store') }}" class="form-grid">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="panel form-main">
            <x-admin.field name="title" label="Judul portofolio" required>
                <input type="text" id="title" name="title" value="{{ old('title', $portfolio->title) }}" required maxlength="150">
            </x-admin.field>

            <x-admin.field name="slug" label="Slug (URL)" hint="Kosongkan agar dibuat otomatis dari judul. Hanya huruf, angka, dan tanda -.">
                <input type="text" id="slug" name="slug" value="{{ old('slug', $portfolio->slug) }}" maxlength="180" placeholder="contoh: logo-kopi-kenangan">
            </x-admin.field>

            <div class="row-2">
                <x-admin.field name="client" label="Klien">
                    <input type="text" id="client" name="client" value="{{ old('client', $portfolio->client) }}" maxlength="150">
                </x-admin.field>
                <x-admin.field name="role" label="Peran saya">
                    <input type="text" id="role" name="role" value="{{ old('role', $portfolio->role) }}" maxlength="150" placeholder="Graphic Designer">
                </x-admin.field>
            </div>

            <x-admin.field name="summary" label="Ringkasan" required hint="Tampil di kartu daftar portofolio (maks. 500 karakter).">
                <textarea id="summary" name="summary" rows="2" maxlength="500" required>{{ old('summary', $portfolio->summary) }}</textarea>
            </x-admin.field>

            <x-admin.field name="description" label="Deskripsi proyek" required hint="Pisahkan paragraf dengan baris baru.">
                <textarea id="description" name="description" rows="9" required>{{ old('description', $portfolio->description) }}</textarea>
            </x-admin.field>

            <x-admin.field name="technologies" label="Teknologi yang digunakan" required hint="Centang minimal satu, atau tulis teknologi baru di bawah.">
                @php $selected = collect(old('technologies', $portfolio->technologies->pluck('id')->all()))->map(fn ($id) => (int) $id); @endphp
                <div class="checks">
                    @foreach ($technologies as $technology)
                        <label class="check-chip">
                            <input type="checkbox" name="technologies[]" value="{{ $technology->id }}" @checked($selected->contains($technology->id))>
                            <span>{{ $technology->name }}</span>
                        </label>
                    @endforeach
                </div>
            </x-admin.field>

            <x-admin.field name="new_technologies" label="Teknologi baru" hint="Pisahkan dengan koma, mis: Canva, Webflow">
                <input type="text" id="new_technologies" name="new_technologies" value="{{ old('new_technologies') }}" maxlength="300">
            </x-admin.field>
        </div>

        <div class="form-side">
            <div class="panel">
                <x-admin.field name="category" label="Kategori" required>
                    <select id="category" name="category" required>
                        @foreach (\App\Models\Portfolio::CATEGORIES as $category)
                            <option value="{{ $category }}" @selected(old('category', $portfolio->category) === $category)>{{ \App\Models\Portfolio::categoryLabel($category) }}</option>
                        @endforeach
                    </select>
                </x-admin.field>

                <x-admin.field name="published_at" label="Tanggal pembuatan/publikasi" required>
                    <input type="date" id="published_at" name="published_at" value="{{ old('published_at', $portfolio->published_at?->format('Y-m-d')) }}" required>
                </x-admin.field>

                <input type="hidden" name="is_featured" value="0">
                <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $portfolio->is_featured))> Tampilkan di Beranda (unggulan)</label>
            </div>

            <div class="panel">
                <x-admin.image-input name="image" label="Gambar cover" :current="$portfolio->image_path" remove-name="remove_image" />

                <x-admin.field name="gallery" label="Tambah gambar galeri" hint="Boleh pilih beberapa sekaligus (maks. 10, masing-masing ≤ 5MB).">
                    <input type="file" id="gallery" name="gallery[]" accept="image/*" multiple>
                </x-admin.field>

                @if ($editing && $portfolio->images->isNotEmpty())
                    <p class="field__label">Galeri sekarang <span class="muted small">(centang untuk menghapus)</span></p>
                    <div class="gallery-grid">
                        @foreach ($portfolio->images as $image)
                            <label class="gallery-grid__item">
                                <img src="{{ asset('storage/'.$image->path) }}" alt="Galeri {{ $loop->iteration }}">
                                <span class="check"><input type="checkbox" name="remove_gallery[]" value="{{ $image->id }}"> Hapus</span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="panel">
                <x-admin.field name="color" label="Warna aksen" required>
                    <x-admin.color-select :value="$portfolio->color" :colors="\App\Models\Portfolio::COLORS" />
                </x-admin.field>
                <x-admin.field name="variant" label="Pola poster (jika tanpa gambar)" required>
                    <select id="variant" name="variant">
                        @foreach (\App\Models\Portfolio::VARIANTS as $variant)
                            <option value="{{ $variant }}" @selected(old('variant', $portfolio->variant) === $variant)>{{ ucfirst($variant) }}</option>
                        @endforeach
                    </select>
                </x-admin.field>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.portfolios.index') }}" class="btn btn--ghost">Batal</a>
                <button type="submit" class="btn btn--dark">{{ $editing ? 'Simpan perubahan' : 'Simpan portofolio' }}</button>
            </div>
        </div>
    </form>
@endsection
