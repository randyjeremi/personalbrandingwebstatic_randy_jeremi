@extends('layouts.admin')

@section('title', 'Pengalaman kerja')
@section('crumb', 'Admin / Tentang')

@section('actions')
    <a href="{{ route('admin.experiences.create') }}" class="btn btn--dark">+ Tambah pengalaman</a>
@endsection

@section('content')
    <x-admin.toolbar placeholder="Cari jabatan atau perusahaan..." />

    <x-admin.bulk-bar :action="route('admin.experiences.bulk-destroy')" label="pengalaman" :total="$experiences->total()" />

    <div class="table-wrap">
        <table class="table">
            <thead><tr><x-admin.check-all /><th>#</th><th>Jabatan</th><th>Organisasi</th><th>Periode</th><th class="t-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($experiences as $experience)
                    <tr>
                        <x-admin.row-check :id="$experience->id" :label="$experience->title" />
                        <td data-label="Urutan"><span class="lb lb--{{ $experience->color }}">{{ $experience->sort_order }}</span></td>
                        <td data-label="Jabatan"><strong>{{ $experience->title }}</strong><div class="muted small">{{ $experience->type }}</div></td>
                        <td data-label="Organisasi">{{ $experience->organization }}</td>
                        <td data-label="Periode" class="nowrap">{{ $experience->period }}</td>
                        <td class="t-right actions">
                            <a href="{{ route('admin.experiences.edit', $experience) }}" class="btn btn--sm btn--ghost">Edit</a>
                            <x-admin.delete-button :action="route('admin.experiences.destroy', $experience)" :item="'pengalaman “'.$experience->title.' — '.$experience->organization.'”'" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada pengalaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $experiences->links() }}
@endsection
