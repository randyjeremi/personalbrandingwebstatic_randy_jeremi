@extends('layouts.admin')

@section('title', 'Kategori blog')
@section('crumb', 'Admin / Blog / Kategori')

@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn--dark">+ Tambah kategori</a>
@endsection

@section('content')
    <x-admin.toolbar placeholder="Cari nama kategori..." :sorts="['name' => 'Nama A–Z', 'blogs' => 'Artikel terbanyak']" />

    <x-admin.bulk-bar :action="route('admin.categories.bulk-destroy')" label="kategori" :total="$categories->total()" />

    <div class="table-wrap">
        <table class="table">
            <thead><tr><x-admin.check-all /><th>Nama</th><th>Slug</th><th>Jumlah artikel</th><th class="t-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <x-admin.row-check :id="$category->id" :label="$category->name" />
                        <td data-label="Nama"><span class="pill"><span class="dot-sm lb--{{ $category->color }}"></span>{{ $category->name }}</span></td>
                        <td data-label="Slug" class="muted">{{ $category->slug }}</td>
                        <td data-label="Artikel">{{ $category->blogs_count }}</td>
                        <td class="t-right actions">
                            <a href="{{ route('blog.index', ['category' => $category->slug]) }}" target="_blank" class="btn btn--sm btn--ghost">Lihat</a>
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn--sm btn--ghost">Edit</a>
                            <x-admin.delete-button :action="route('admin.categories.destroy', $category)" :item="'kategori “'.$category->name.'”'" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $categories->links() }}
@endsection
