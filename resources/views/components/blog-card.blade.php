{{-- Kartu artikel blog. $post = model App\Models\Blog --}}
@props([
    'post',
    'featured' => false,
])

@php $url = route('blog.show', $post); @endphp

<article {{ $attributes->merge(['class' => 'bcard'.($featured ? ' bcard--featured' : '')]) }} data-reveal="card">
    <a href="{{ $url }}" class="bcard__media" data-cursor="{{ __('site.cursor.read') }}" tabindex="-1" aria-hidden="true">
        <x-poster :color="$post->color" :variant="$post->variant" :image="$post->cover_path" :alt="$post->title" />
    </a>

    <div class="bcard__body">
        <div class="meta">
            <x-line-badge :letter="mb_substr($post->category->name, 0, 1)" :color="$post->color" size="sm" />
            <span class="meta__cat">{{ $post->category->name }}</span>
            <span class="meta__dot" aria-hidden="true"></span>
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat(__('site.date_short')) }}</time>
            @isset($post->comments_count)
                <span class="meta__dot" aria-hidden="true"></span>
                <span>{{ trans_choice('blog.comments.count', $post->comments_count, ['count' => $post->comments_count]) }}</span>
            @endisset
        </div>

        <h3 class="bcard__title"><a href="{{ $url }}">{{ $post->title }}</a></h3>
        <p class="bcard__excerpt">{{ $post->excerpt }}</p>

        <a href="{{ $url }}" class="link-arrow">{{ __('site.read_more') }} <x-arrow /></a>
    </div>
</article>
