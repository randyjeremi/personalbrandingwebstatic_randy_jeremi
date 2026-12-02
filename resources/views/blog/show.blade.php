@extends('layouts.app')

@section('title', $post->title)
@section('description', $post->excerpt)

@section('content')

    <article class="article">
        <header class="page-hero page-hero--detail" data-station="{{ $post->category->name }}">
            <a href="{{ route('blog.index') }}" class="back-link" data-reveal="fade"><x-arrow dir="left" /> {{ __('blog.back') }}</a>

            <div class="meta meta--lg" data-reveal="fade">
                <x-line-badge :letter="mb_substr($post->category->name, 0, 1)" :color="$post->color" size="sm" />
                <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" class="meta__cat">{{ $post->category->name }}</a>
                <span class="meta__dot" aria-hidden="true"></span>
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat(__('site.date')) }}</time>
                <span class="meta__dot" aria-hidden="true"></span>
                <span>{{ __('blog.read_time', ['minutes' => $post->read_time]) }}</span>
            </div>

            <h1 class="article__title" data-reveal="lines"><span class="stitle__line"><span>{{ $post->title }}</span></span></h1>
        </header>

        <div class="detail-media detail-media--article" data-reveal="card">
            <x-poster :color="$post->color" :variant="$post->variant" :image="$post->cover_path" :alt="$post->title" />
        </div>

        {{-- Isi artikel dari database (Markdown → HTML; HTML mentah sudah dibuang di model). --}}
        <div @class(['prose', 'prose--article', 'prose--dark-quote' => in_array($post->color, ['blue', 'red', 'green'])])
             style="--c: var(--{{ $post->color }})" data-station="{{ __('site.read_more') }}">
            <p class="lead">{{ $post->excerpt }}</p>
            {!! $post->content_html !!}
        </div>

        {{-- ============ KOMENTAR ============ --}}
        <section class="comments" id="comments" data-station="{{ __('blog.comments.title') }}">
            <h2 class="comments__title">{{ __('blog.comments.title') }} <span>({{ $post->comments->count() }})</span></h2>

            @if (session('success'))
                <p class="notice notice--success" role="status">{{ session('success') }}</p>
            @endif

            <form method="POST" action="{{ route('blog.comment', $post) }}#comments" class="comment-form" novalidate>
                @csrf
                <div class="comment-form__row">
                    <label class="form-field">
                        <span>{{ __('blog.comments.name') }} *</span>
                        <input type="text" name="name" value="{{ old('name') }}" maxlength="100" required>
                        @error('name')<small class="form-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="form-field">
                        <span>{{ __('blog.comments.email') }}</span>
                        <input type="email" name="email" value="{{ old('email') }}" maxlength="150">
                        @error('email')<small class="form-error">{{ $message }}</small>@enderror
                    </label>
                </div>
                <label class="form-field">
                    <span>{{ __('blog.comments.body') }} *</span>
                    <textarea name="body" rows="4" maxlength="1000" required>{{ old('body') }}</textarea>
                    @error('body')<small class="form-error">{{ $message }}</small>@enderror
                </label>
                <button type="submit" class="btn btn--dark"><span class="btn__label" data-text="{{ __('blog.comments.submit') }}"><span>{{ __('blog.comments.submit') }}</span></span></button>
            </form>

            <ol class="comment-list">
                @forelse ($post->comments as $comment)
                    <li class="comment">
                        <span class="comment__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($comment->name, 0, 1)) }}</span>
                        <div>
                            <p class="comment__meta"><strong>{{ $comment->name }}</strong> · <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->translatedFormat(__('site.date')) }}</time></p>
                            <p class="comment__body">{{ $comment->body }}</p>
                        </div>
                    </li>
                @empty
                    <li class="comment comment--empty">{{ __('blog.comments.empty') }}</li>
                @endforelse
            </ol>
        </section>

        <nav class="pager" aria-label="{{ __('blog.other') }}">
            @if ($newer)
                <a href="{{ route('blog.show', $newer) }}" class="pager__link">
                    <span class="eyebrow"><x-arrow dir="left" /> {{ __('blog.newer') }}</span>
                    <span>{{ $newer->title }}</span>
                </a>
            @else
                <span></span>
            @endif

            @if ($older)
                <a href="{{ route('blog.show', $older) }}" class="pager__link pager__link--next">
                    <span class="eyebrow">{{ __('blog.older') }} <x-arrow /></span>
                    <span>{{ $older->title }}</span>
                </a>
            @endif
        </nav>
    </article>

    @if ($related->isNotEmpty())
        <section class="section" data-station="{{ __('blog.related_title') }}">
            <x-section-title :title="__('blog.related_title')" :muted="__('blog.related_muted')" size="lg" />
            <div class="grid-2">
                @foreach ($related as $item)
                    <x-blog-card :post="$item" />
                @endforeach
            </div>
        </section>
    @endif

@endsection
