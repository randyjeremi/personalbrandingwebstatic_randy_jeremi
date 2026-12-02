{{--
    Input upload gambar + pratinjau gambar lama + opsi hapus.
    Jika tidak memilih file baru saat edit, gambar lama tetap dipakai.
--}}
@props([
    'name',
    'label',
    'current' => null,      // path relatif storage, mis. "storage/portfolios/a.webp"
    'removeName' => null,   // nama checkbox untuk menghapus gambar lama
])

<x-admin.field :name="$name" :label="$label" hint="JPG, PNG, WEBP, AVIF, atau GIF. Maksimal 5MB.">
    <div class="image-input">
        <img id="preview-{{ $name }}" src="{{ $current ? asset($current) : '' }}" alt="Pratinjau {{ $label }}" class="image-input__preview" @if (! $current) hidden @endif>
        @unless ($current)
            <div class="image-input__empty" aria-hidden="true">Belum ada gambar</div>
        @endunless
        <div class="image-input__controls">
            <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/*" data-preview="preview-{{ $name }}">
            @if ($current && $removeName)
                <label class="check"><input type="checkbox" name="{{ $removeName }}" value="1"> Hapus gambar ini</label>
            @endif
            @if ($current)
                <p class="field__hint">Biarkan kosong untuk tetap memakai gambar sekarang.</p>
            @endif
        </div>
    </div>
</x-admin.field>
