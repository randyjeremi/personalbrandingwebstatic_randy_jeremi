@extends('layouts.app')

@section('title', $project->title)
@section('description', $project->summary)

@section('content')

    <article>
        <header class="page-hero page-hero--detail" data-station="{{ $project->category_label }}">
            <a href="{{ route('portfolio.index') }}" class="back-link" data-reveal="fade"><x-arrow dir="left" /> {{ __('portfolio.back') }}</a>

            <div class="detail-sign" data-reveal="fade">
                <span class="detail-sign__num">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="detail-sign__cat">{{ $project->category_label }}</span>
            </div>

            <x-section-title tag="h1" :title="$project->title" :muted="$project->client" size="xl" />
        </header>

        @if (count($project->gallery) > 0)
            <div class="detail-gallery" data-reveal="card">
                <x-carousel :images="$project->gallery" :title="$project->title" />
            </div>
        @else
            <div class="detail-media" data-reveal="card">
                <x-poster :color="$project->color" :variant="$project->variant"
                          :alt="__('site.project_alt', ['title' => $project->title])" :letter="mb_substr($project->category_label, 0, 1)" :label="$project->year" />
            </div>
        @endif

        <section class="section detail-body" data-station="{{ __('portfolio.spec.role') }}">
            <dl class="spec" data-reveal="fade">
                @if ($project->client)
                    <div><dt>{{ __('portfolio.spec.client') }}</dt><dd>{{ $project->client }}</dd></div>
                @endif
                <div><dt>{{ __('portfolio.spec.year') }}</dt><dd><time datetime="{{ $project->published_at->toDateString() }}">{{ $project->published_at->translatedFormat(__('site.date')) }}</time></dd></div>
                @if ($project->role)
                    <div><dt>{{ __('portfolio.spec.role') }}</dt><dd>{{ $project->role }}</dd></div>
                @endif
                <div>
                    <dt>{{ __('portfolio.spec.tech') }}</dt>
                    <dd>
                        <ul class="tags">
                            @foreach ($project->technologies as $tech)
                                <li><a href="{{ route('portfolio.index', ['q' => $tech->name]) }}">{{ $tech->name }}</a></li>
                            @endforeach
                        </ul>
                    </dd>
                </div>
            </dl>

            <div class="prose">
                <p class="lead" data-reveal="fade">{{ $project->summary }}</p>
                @foreach ($project->paragraphs as $paragraph)
                    <p data-reveal="fade">{{ $paragraph }}</p>
                @endforeach
            </div>
        </section>
    </article>

    @if ($next)
        <a href="{{ route('portfolio.show', $next) }}" @class(['next-project', 'is-dark' => in_array($next->color, ['blue', 'red', 'green'])])
           style="--c: var(--{{ $next->color }})" data-cursor="{{ __('site.cursor.next') }}" data-station="{{ __('portfolio.next') }}">
            <span class="eyebrow">{{ __('portfolio.next') }}</span>
            <span class="next-project__title">{{ $next->title }}</span>
            <span class="next-project__arrow"><x-arrow /></span>
        </a>
    @endif

@endsection
