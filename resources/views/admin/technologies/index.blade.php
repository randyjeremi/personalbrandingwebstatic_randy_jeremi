@extends('layouts.admin')

@section('title', 'Teknologi')
@section('crumb', 'Admin / Portofolio / Teknologi')

@section('actions')
    <a href="{{ route('admin.technologies.create') }}" class="btn btn--dark">+ Tambah teknologi</a>
@endsection

@section('content')
    <x-admin.toolbar placeholder="Cari teknologi..." :sorts="['name' => 'Nama A–Z', 'used' => 'Paling sering dipakai']" />

    <x-admin.bulk-bar :action="route('admin.technologies.bulk-destroy')" label="teknologi" :total="$technologies->total()" />

    <div class="table-wrap">
        <table class="table">
            <thead><tr><x-admin.check-all /><th>Nama</th><th>Slug</th><th>Dipakai di</th><th class="t-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($technologies as $technology)
                    <tr>
                        <x-admin.row-check :id="$technology->id" :label="$technology->name" />
                        <td data-label="Nama"><strong>{{ $technology->name }}</strong></td>
                        <td data-label="Slug" class="muted">{{ $technology->slug }}</td>
                        <td data-label="Dipakai di">{{ $technology->portfolios_count }} portofolio</td>
                        <td class="t-right actions">
                            <a href="{{ route('admin.portfolios.index', ['q' => $technology->name]) }}" class="btn btn--sm btn--ghost">Proyek</a>
                            <a href="{{ route('admin.technologies.edit', $technology) }}" class="btn btn--sm btn--ghost">Edit</a>
                            <x-admin.delete-button :action="route('admin.technologies.destroy', $technology)" :item="'teknologi “'.$technology->name.'” (akan dilepas dari semua portofolio)'" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada teknologi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $technologies->links() }}
@endsection
