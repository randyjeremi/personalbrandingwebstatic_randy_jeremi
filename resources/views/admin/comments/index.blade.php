@extends('layouts.admin')

@section('title', 'Komentar')
@section('crumb', 'Admin / Blog / Komentar')

@section('content')
    <x-admin.toolbar placeholder="Cari nama, isi komentar, atau judul artikel..." :sorts="['newest' => 'Terbaru', 'oldest' => 'Terlama']" />

    <p class="result-count">{{ $comments->total() }} komentar</p>

    <x-admin.bulk-bar :action="route('admin.comments.bulk-destroy')" label="komentar" :total="$comments->total()" />

    <div class="table-wrap">
        <table class="table">
            <thead><tr><x-admin.check-all /><th>Pengirim</th><th>Komentar</th><th>Artikel</th><th>Waktu</th><th class="t-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($comments as $comment)
                    <tr>
                        <x-admin.row-check :id="$comment->id" :label="$comment->name" />
                        <td data-label="Pengirim"><strong>{{ $comment->name }}</strong><div class="muted small">{{ $comment->email ?? '—' }}</div></td>
                        <td data-label="Komentar" class="wrap">{{ $comment->body }}</td>
                        <td data-label="Artikel"><a href="{{ route('blog.show', $comment->blog) }}#comments" target="_blank">{{ \Illuminate\Support\Str::limit($comment->blog->title, 40) }}</a></td>
                        <td data-label="Waktu" class="nowrap">{{ $comment->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="t-right actions">
                            <x-admin.delete-button :action="route('admin.comments.destroy', $comment)" :item="'komentar dari '.$comment->name" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Tidak ada komentar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $comments->links() }}
@endsection
