{{--
    Baris pencarian + pengurutan untuk halaman daftar admin.
    Contoh: <x-admin.toolbar :sorts="['newest' => 'Terbaru']" placeholder="Cari judul..."> ...filter tambahan... </x-admin.toolbar>
--}}
@props([
    'sorts' => [],
    'placeholder' => 'Cari...',
])

<form method="GET" class="toolbar" role="search">
    <label class="toolbar__search">
        <span class="sr-only">Kata kunci</span>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}">
    </label>

    {{ $slot }}

    @if (count($sorts))
        <label>
            <span class="sr-only">Urutkan</span>
            <select name="sort" onchange="this.form.submit()">
                @foreach ($sorts as $value => $label)
                    <option value="{{ $value }}" @selected(request('sort', array_key_first($sorts)) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    @endif

    <button type="submit" class="btn btn--dark">Cari</button>
    @if (request()->hasAny(['q', 'sort', 'category']))
        <a href="{{ url()->current() }}" class="btn btn--ghost">Reset</a>
    @endif
</form>
