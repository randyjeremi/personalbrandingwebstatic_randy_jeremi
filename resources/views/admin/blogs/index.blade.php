@extends('layouts.admin')

@section('title', 'Artikel blog')
@section('crumb', 'Admin / Blog')

@section('actions')
    <a href="{{ route('admin.blogs.create') }}" class="btn btn--dark">+ Tambah artikel</a>
@endsection

@section('content')
    <x-admin.toolbar placeholder="Cari judul, isi, atau kategori..."
        :sorts="['newest' => 'Terbaru', 'oldest' => 'Terlama', 'title_asc' => 'Judul A–Z', 'title_desc' => 'Judul Z–A']">
        <label>
            <span class="sr-only">Kategori</span>
            <select name="category" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($categories as $slug => $name)
                    <option value="{{ $slug }}" @selected(request('category') === $slug)>{{ $name }}</option>
                @endforeach
            </select>
        </label>
    </x-admin.toolbar>

    <p class="result-count">{{ $blogs->total() }} artikel @if (request('q')) untuk “{{ request('q') }}” @endif</p>

    <x-admin.bulk-bar :action="route('admin.blogs.bulk-destroy')" label="artikel" :total="$blogs->total()" />

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><x-admin.check-all />
                    <th>Sampul</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Komentar</th>
                    <th>Publikasi</th>
                    <th class="t-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($blogs as $blog)
                    <tr>
                        <x-admin.row-check :id="$blog->id" :label="$blog->title" />
                        <td data-label="Sampul">
                            @if ($blog->cover_path)
                                <img src="{{ asset($blog->cover_path) }}" alt="" class="thumb">
                            @else
                                <span class="thumb thumb--empty lb--{{ $blog->color }}">{{ mb_substr($blog->title, 0, 1) }}</span>
                            @endif
                        </td>
                        <td data-label="Judul">
                            <strong>{{ $blog->title }}</strong>
                            <div class="muted small">/blog/{{ $blog->slug }}</div>
                        </td>
                        <td data-label="Kategori"><span class="pill"><span class="dot-sm lb--{{ $blog->color }}"></span>{{ $blog->category->name }}</span></td>
                        <td data-label="Komentar">{{ $blog->comments_count }}</td>
                        <td data-label="Publikasi" class="nowrap">
                            {{ $blog->published_at->translatedFormat('d M Y') }}
                            @if ($blog->published_at->isFuture())<span class="pill">Terjadwal</span>@endif
                        </td>
                        <td class="t-right actions">
                            <a href="{{ route('blog.show', $blog) }}" target="_blank" class="btn btn--sm btn--ghost">Lihat</a>
                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn--sm btn--ghost">Edit</a>
                            <x-admin.delete-button :action="route('admin.blogs.destroy', $blog)" :item="'artikel “'.$blog->title.'” beserta komentarnya'" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Tidak ada artikel yang cocok. <a href="{{ route('admin.blogs.create') }}">Tulis artikel</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $blogs->links() }}
@endsection
