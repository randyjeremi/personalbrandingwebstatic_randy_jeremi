{{-- Tombol hapus dengan konfirmasi agar tidak terhapus tanpa sengaja. --}}
@props([
    'action',
    'item' => 'data ini',
])

<form method="POST" action="{{ $action }}" class="inline" data-confirm="Yakin ingin menghapus {{ $item }}? Tindakan ini tidak bisa dibatalkan.">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->merge(['class' => 'btn btn--sm btn--danger']) }}>{{ $slot->isEmpty() ? 'Hapus' : $slot }}</button>
</form>
