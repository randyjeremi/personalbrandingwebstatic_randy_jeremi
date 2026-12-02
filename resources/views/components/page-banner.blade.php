{{-- Gambar banner halaman (diunggah di Admin → Pengaturan & banner). Tidak tampil jika kosong. --}}
@props(['key', 'alt' => ''])

@php $image = site_image($key); @endphp

@if ($image)
    <figure {{ $attributes->merge(['class' => 'page-banner']) }} data-reveal="card">
        <img src="{{ asset($image) }}" alt="{{ $alt }}">
    </figure>
@endif
