@extends('layouts.app')

@section('title', __('blog.title'))

@section('content')

    <section class="page-hero" data-station="{{ __('blog.title') }}">
        <div class="page-hero__label" data-reveal="fade">
            <x-line-badge letter="4" color="green" size="sm" />
            <span class="eyebrow">{{ __('blog.label', ['count' => $posts->total()]) }}</span>
        </div>
        <x-section-title tag="h1" :title="__('blog.heading')" :muted="__('blog.muted')" size="hero" />
        <p class="lead page-hero__lead" data-reveal="fade">{{ __('blog.lead') }}</p>

        <x-page-banner key="blog_banner" :alt="__('blog.title')" />

        <x-list-controls :categories="$categories" :sorts="$sorts" :placeholder="__('blog.search_placeholder')" />
    </section>

    <section class="section section--flush" data-station="{{ __('blog.back') }}">
        @if (request('q'))
            <p class="list-result">{{ __('site.list.results', ['count' => $posts->total(), 'q' => request('q')]) }}</p>
        @endif

        <div class="grid-3 grid-3--blog">
            @forelse ($posts as $post)
                <x-blog-card :post="$post" :featured="$loop->first && $posts->onFirstPage() && ! request()->hasAny(['q', 'category', 'sort'])" />
            @empty
                <p class="list-empty">{{ __('site.list.empty') }}</p>
            @endforelse
        </div>

        {{ $posts->links() }}
    </section>

@endsection
