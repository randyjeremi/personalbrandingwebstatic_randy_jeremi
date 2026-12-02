@extends('layouts.admin')

@section('title', 'Dashboard')
@section('crumb', 'Halo, '.auth()->user()->name)

@section('actions')
    <a href="{{ route('admin.portfolios.create') }}" class="btn btn--dark">+ Portofolio</a>
    <a href="{{ route('admin.blogs.create') }}" class="btn btn--ghost">+ Artikel</a>
@endsection

@section('content')
    <div class="cards">
        @foreach ($counts as $count)
            <a href="{{ route($count['route']) }}" class="stat-card">
                <span class="lb lb--{{ $count['color'] }}">{{ mb_substr($count['label'], 0, 1) }}</span>
                <strong>{{ $count['value'] }}</strong>
                <span>{{ $count['label'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="grid-2">
        <section class="panel">
            <div class="panel__head">
                <h2>Portofolio terbaru</h2>
                <a href="{{ route('admin.portfolios.index') }}">Semua →</a>
            </div>
            <ul class="list">
                @forelse ($latestPortfolios as $portfolio)
                    <li>
                        <a href="{{ route('admin.portfolios.edit', $portfolio) }}">{{ $portfolio->title }}</a>
                        <span class="muted">{{ $portfolio->published_at->translatedFormat('d M Y') }}</span>
                    </li>
                @empty
                    <li class="muted">Belum ada portofolio.</li>
                @endforelse
            </ul>
        </section>

        <section class="panel">
            <div class="panel__head">
                <h2>Komentar terbaru</h2>
                <a href="{{ route('admin.comments.index') }}">Semua →</a>
            </div>
            <ul class="list">
                @forelse ($latestComments as $comment)
                    <li>
                        <span><strong>{{ $comment->name }}</strong> di <a href="{{ route('blog.show', $comment->blog) }}" target="_blank">{{ \Illuminate\Support\Str::limit($comment->blog->title, 40) }}</a></span>
                        <span class="muted">{{ $comment->created_at->diffForHumans() }}</span>
                    </li>
                @empty
                    <li class="muted">Belum ada komentar.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="panel">
        <div class="panel__head"><h2>Pintasan</h2></div>
        <div class="shortcuts">
            <a href="{{ route('admin.settings.edit') }}" class="btn btn--ghost">Ganti foto profil & banner</a>
            <a href="{{ route('admin.experiences.create') }}" class="btn btn--ghost">+ Pengalaman kerja</a>
            <a href="{{ route('admin.social-links.create') }}" class="btn btn--ghost">+ Kontak media sosial</a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn--ghost">+ Kategori blog</a>
            <a href="{{ route('admin.technologies.create') }}" class="btn btn--ghost">+ Teknologi</a>
        </div>
    </section>
@endsection
