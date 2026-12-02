@extends('layouts.app')

@section('title', __('portfolio.title'))

@section('content')

    <section class="page-hero" data-station="{{ __('portfolio.title') }}">
        <div class="page-hero__label" data-reveal="fade">
            <x-line-badge letter="3" color="red" size="sm" />
            <span class="eyebrow">{{ __('portfolio.label', ['count' => $projects->total()]) }}</span>
        </div>
        <x-section-title tag="h1" :title="__('portfolio.heading')" :muted="__('portfolio.muted')" size="hero" />
        <p class="lead page-hero__lead" data-reveal="fade">{{ __('portfolio.lead') }}</p>

        <x-page-banner key="portfolio_banner" :alt="__('portfolio.title')" />

        <x-list-controls :categories="$categories" :sorts="$sorts" :placeholder="__('portfolio.search_placeholder')" />
    </section>

    <section class="section section--flush" data-station="{{ __('portfolio.back') }}">
        @if (request('q'))
            <p class="list-result">{{ __('site.list.results', ['count' => $projects->total(), 'q' => request('q')]) }}</p>
        @endif

        <div class="bento bento--even">
            @forelse ($projects as $i => $project)
                <x-portfolio-card :project="$project" :index="$projects->firstItem() + $i - 1" />
            @empty
                <p class="list-empty">{{ __('site.list.empty') }}</p>
            @endforelse
        </div>

        {{ $projects->links() }}
    </section>

@endsection
