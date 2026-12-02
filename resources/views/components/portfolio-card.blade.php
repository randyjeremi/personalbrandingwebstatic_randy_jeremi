{{-- Kartu portofolio bergaya papan stasiun. $project = model App\Models\Portfolio --}}
@props([
    'project',
    'index' => 0,
    'wide' => false,
])

<article {{ $attributes->merge(['class' => 'pcard'.($wide ? ' pcard--wide' : '')]) }} data-reveal="card">
    <a href="{{ route('portfolio.show', $project) }}" class="pcard__link" data-cursor="{{ __('site.cursor.view') }}">
        <header class="pcard__sign">
            <span class="pcard__num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="pcard__title">
                <strong>{{ $project->title }}</strong>
                <em>{{ $project->client ?: $project->category_label }} · {{ $project->year }}</em>
            </span>
            <span class="pcard__go"><x-arrow dir="ne" /></span>
        </header>

        <div class="pcard__media">
            <x-poster :color="$project->color" :variant="$project->variant" :image="$project->image_path"
                      :alt="__('site.project_alt', ['title' => $project->title])" :letter="mb_substr($project->category_label, 0, 1)" />
        </div>

        <div class="pcard__body">
            <p>{{ $project->summary }}</p>
            <ul class="tags" aria-label="{{ __('site.tech_label') }}">
                @foreach ($project->technologies as $tech)
                    <li>{{ $tech->name }}</li>
                @endforeach
            </ul>
        </div>
    </a>
</article>
