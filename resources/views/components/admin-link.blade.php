{{-- Tautan ke halaman admin: "Masuk admin" untuk pengunjung, "Panel admin" jika sudah login. --}}
@auth
    <a href="{{ route('admin.dashboard') }}" {{ $attributes->merge(['class' => 'admin-link']) }}>
        <span class="admin-link__icon" aria-hidden="true">●</span>{{ __('site.admin.panel') }}
    </a>
@else
    <a href="{{ route('login') }}" {{ $attributes->merge(['class' => 'admin-link']) }} rel="nofollow">
        <span class="admin-link__icon" aria-hidden="true">🔒</span>{{ __('site.admin.login') }}
    </a>
@endauth
