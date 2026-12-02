{{--
    Bilah aksi massal: muncul saat ada baris yang dicentang.
    Checkbox baris (<x-admin.row-check>) terhubung ke form ini lewat atribut form="bulk-form".

    Contoh: <x-admin.bulk-bar :action="route('admin.portfolios.bulk-destroy')" label="portofolio" :total="$portfolios->total()" />
--}}
@props([
    'action',
    'label' => 'data',
    'total' => 0,      // jumlah semua data yang cocok dengan pencarian (semua halaman)
])

<form method="POST" action="{{ $action }}" id="bulk-form" class="bulk-bar" data-bulk data-label="{{ $label }}" data-total="{{ $total }}" hidden>
    @csrf
    @method('DELETE')
    {{-- Bawa pencarian/filter saat ini supaya "pilih semua hasil" menghapus data yang tepat. --}}
    @foreach (['q', 'category', 'sort'] as $key)
        @if (request($key))
            <input type="hidden" name="{{ $key }}" value="{{ request($key) }}">
        @endif
    @endforeach
    <input type="hidden" name="all" value="0" data-bulk-all>

    <span class="bulk-bar__count"><strong data-bulk-count>0</strong> {{ $label }} dipilih</span>

    <button type="button" class="bulk-bar__link" data-bulk-select-everything hidden>
        Pilih semua {{ $total }} {{ $label }}{{ request()->hasAny(['q', 'category']) ? ' yang cocok' : '' }}
    </button>

    <span class="bulk-bar__spacer"></span>
    <button type="button" class="btn btn--sm btn--ghost" data-bulk-clear>Batal pilih</button>
    <button type="submit" class="btn btn--sm btn--danger-solid">Hapus yang dipilih</button>
</form>
