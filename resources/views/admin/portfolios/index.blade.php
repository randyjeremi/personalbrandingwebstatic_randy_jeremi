@extends('layouts.admin')

@section('title', 'Portofolio')
@section('crumb', 'Admin / Portofolio')

@section('actions')
    <a href="{{ route('admin.portfolios.create') }}" class="btn btn--dark">+ Tambah portofolio</a>
@endsection

@section('content')
    <x-admin.toolbar placeholder="Cari judul, deskripsi, klien, atau teknologi..."
        :sorts="['newest' => 'Terbaru', 'oldest' => 'Terlama', 'title_asc' => 'Judul A–Z', 'title_desc' => 'Judul Z–A']">
        <label>
            <span class="sr-only">Kategori</span>
            <select name="category" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Portfolio::CATEGORIES as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ \App\Models\Portfolio::categoryLabel($category) }}</option>
                @endforeach
            </select>
        </label>
    </x-admin.toolbar>

    <p class="result-count">{{ $portfolios->total() }} portofolio @if (request('q')) untuk “{{ request('q') }}” @endif</p>

    <x-admin.bulk-bar :action="route('admin.portfolios.bulk-destroy')" label="portofolio" :total="$portfolios->total()" />

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><x-admin.check-all />
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Teknologi</th>
                    <th>Tanggal</th>
                    <th class="t-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($portfolios as $portfolio)
                    <tr>
                        <x-admin.row-check :id="$portfolio->id" :label="$portfolio->title" />
                        <td data-label="Gambar">
                            @if ($portfolio->image_path)
                                <img src="{{ asset($portfolio->image_path) }}" alt="" class="thumb">
                            @else
                                <span class="thumb thumb--empty lb--{{ $portfolio->color }}">{{ mb_substr($portfolio->title, 0, 1) }}</span>
                            @endif
                        </td>
                        <td data-label="Judul">
                            <strong>{{ $portfolio->title }}</strong>
                            @if ($portfolio->is_featured)<span class="pill pill--star">★ Unggulan</span>@endif
                            <div class="muted small">/portfolio/{{ $portfolio->slug }}</div>
                        </td>
                        <td data-label="Kategori"><span class="pill">{{ $portfolio->category_label }}</span></td>
                        <td data-label="Teknologi" class="small">{{ $portfolio->technologies->pluck('name')->join(', ') }}</td>
                        <td data-label="Tanggal" class="nowrap">{{ $portfolio->published_at->translatedFormat('d M Y') }}</td>
                        <td class="t-right actions">
                            <a href="{{ route('portfolio.show', $portfolio) }}" target="_blank" class="btn btn--sm btn--ghost">Lihat</a>
                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn--sm btn--ghost">Edit</a>
                            <x-admin.delete-button :action="route('admin.portfolios.destroy', $portfolio)" :item="'portofolio “'.$portfolio->title.'”'" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Tidak ada portofolio yang cocok. <a href="{{ route('admin.portfolios.create') }}">Tambah baru</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $portfolios->links() }}
@endsection
