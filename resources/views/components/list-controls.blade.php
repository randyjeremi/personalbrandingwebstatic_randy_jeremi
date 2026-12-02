{{--
    Pencarian + filter kategori + pengurutan untuk halaman daftar publik (portofolio & blog).
    Data dikirim lewat query string (?q=...&category=...&sort=...) dan diproses di controller.
--}}
@props([
    'categories' => [],     // [kode => label]
    'sorts' => [],          // ['newest', 'oldest', ...]
    'placeholder' => '',
])

<form method="GET" class="list-controls" role="search" data-reveal="fade">
    <label class="list-controls__search">
        <span class="sr-only">{{ __('site.list.search_label') }}</span>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}">
    </label>

    <label>
        <span class="sr-only">{{ __('site.filter_label') }}</span>
        <select name="category" onchange="this.form.submit()">
            <option value="">{{ __('site.list.all_categories') }}</option>
            @foreach ($categories as $key => $label)
                <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </label>

    <label>
        <span class="sr-only">{{ __('site.list.sort_label') }}</span>
        <select name="sort" onchange="this.form.submit()">
            @foreach ($sorts as $sort)
                <option value="{{ $sort }}" @selected(request('sort', 'newest') === $sort)>{{ __("site.list.sorts.{$sort}") }}</option>
            @endforeach
        </select>
    </label>

    <button type="submit" class="chip is-active">{{ __('site.list.search_button') }}</button>
    @if (request()->hasAny(['q', 'category', 'sort']))
        <a href="{{ url()->current() }}" class="chip">{{ __('site.list.reset') }}</a>
    @endif
</form>
