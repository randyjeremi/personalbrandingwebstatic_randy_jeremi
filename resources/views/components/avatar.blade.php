{{-- Foto profil (diunggah di Admin → Pengaturan). Jika belum ada, tampilkan inisial. --}}
@props(['size' => 'md'])

@php $photo = site_image('profile_photo'); @endphp

<span {{ $attributes->merge(['class' => "avatar avatar--{$size}"]) }}>
    @if ($photo)
        <img src="{{ asset($photo) }}" alt="{{ __('site.photo_alt', ['name' => config('site.name')]) }}">
    @else
        <span class="avatar__initials" role="img" aria-label="{{ __('site.avatar_alt', ['name' => config('site.name')]) }}">{{ config('site.initials') }}</span>
    @endif
</span>
