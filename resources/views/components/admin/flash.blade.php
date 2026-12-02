{{-- Pesan keberhasilan / kegagalan operasi (session flash) + ringkasan error validasi. --}}
@if (session('success'))
    <div class="alert alert--success" role="status">✓ {{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert--error" role="alert">✕ {{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert--error" role="alert">
        <strong>Data belum bisa disimpan.</strong> Periksa kembali isian yang ditandai merah.
    </div>
@endif
