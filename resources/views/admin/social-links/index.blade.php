@extends('layouts.admin')

@section('title', 'Media sosial')
@section('crumb', 'Admin / Kontak')

@section('actions')
    <a href="{{ route('admin.social-links.create') }}" class="btn btn--dark">+ Tambah kontak</a>
@endsection

@section('content')
    <p class="result-count">Tampil di halaman Kontak, menu, dan footer — diurutkan berdasarkan kolom urutan.</p>

    <x-admin.bulk-bar :action="route('admin.social-links.bulk-destroy')" label="kontak" :total="$links->count()" />

    <div class="table-wrap">
        <table class="table">
            <thead><tr><x-admin.check-all /><th>Lencana</th><th>Platform</th><th>URL</th><th>Urutan</th><th class="t-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($links as $link)
                    <tr>
                        <x-admin.row-check :id="$link->id" :label="$link->name" />
                        <td data-label="Lencana"><span class="lb lb--{{ $link->color }}">{{ $link->letter }}</span></td>
                        <td data-label="Platform"><strong>{{ $link->name }}</strong><div class="muted small">{{ $link->handle }}</div></td>
                        <td data-label="URL" class="small wrap"><a href="{{ $link->url }}" target="_blank" rel="noopener">{{ $link->url }}</a></td>
                        <td data-label="Urutan">{{ $link->sort_order }}</td>
                        <td class="t-right actions">
                            <a href="{{ route('admin.social-links.edit', $link) }}" class="btn btn--sm btn--ghost">Edit</a>
                            <x-admin.delete-button :action="route('admin.social-links.destroy', $link)" :item="'kontak '.$link->name" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada kontak media sosial.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
