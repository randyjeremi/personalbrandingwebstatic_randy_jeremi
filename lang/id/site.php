<?php

// Teks antarmuka umum (layout, navbar, footer, komponen).
return [

    'role' => 'Graphic & UI/UX Designer',
    'tagline' => 'Saya merancang identitas visual, antarmuka, dan motion yang membuat brand mudah dikenali dan mudah dipilih.',
    'location' => 'Surabaya, Indonesia',
    'status' => 'Open to work',
    'work_modes' => 'On-site · Hybrid · Remote',

    'nav' => [
        'home' => 'Beranda',
        'about' => 'Tentang',
        'portfolio' => 'Portofolio',
        'blog' => 'Blog',
        'contact' => 'Kontak',
    ],
    'main_nav' => 'Navigasi utama',
    'quick_nav' => 'Navigasi cepat',
    'home_link' => ':name — Beranda',
    'header_cta' => 'Hubungi Saya',
    'menu' => 'Menu',
    'close' => 'Tutup',
    'admin' => ['login' => 'Masuk admin', 'panel' => 'Panel admin'],

    'language' => 'Bahasa',
    'theme' => 'Tema',
    'themes' => [
        'light' => 'Terang',
        'dark' => 'Gelap',
        'contrast' => 'Kontras',
    ],

    'cta_pill' => 'Punya proyek? Ayo ngobrol',
    'cta_pill_button' => 'Hubungi',

    'footer' => [
        'title' => 'Mari bikin setiap',
        'muted' => 'piksel berarti.',
        'button' => 'Ayo ngobrol',
        'toc' => 'Daftar Isi',
        'skills' => 'Keahlian',
        'contact' => 'Kontak',
        'made_with' => 'Dibuat dengan Laravel :version',
    ],
    'services_short' => ['Branding & Identitas Visual', 'UI/UX & Web Design', 'Motion Graphics', 'AI-Assisted Creative'],

    'read_more' => 'Baca Selengkapnya',
    'all' => 'Semua',
    'filter_label' => 'Filter kategori',
    'tech_label' => 'Teknologi yang digunakan',
    'skills_label' => 'Keahlian',
    'scroll_down' => 'Gulir ke bawah',
    'photo_alt' => 'Foto :name',
    'avatar_alt' => 'Avatar :name',
    'project_alt' => 'Ilustrasi proyek :title',

    'cursor' => [
        'view' => 'Lihat',
        'read' => 'Baca',
        'next' => 'Lanjut',
        'send' => 'Kirim',
        'drag' => 'Geser',
    ],

    'copy' => [
        'button' => 'Salin email',
        'done' => 'Tersalin ✓',
        'fail' => 'Gagal menyalin',
    ],

    'carousel' => [
        'gallery' => 'Galeri :title',
        'image' => ':title, gambar :n dari :total',
        'dot' => 'Gambar :n',
        'prev' => 'Gambar sebelumnya',
        'next' => 'Gambar berikutnya',
    ],

    // Format tanggal untuk Carbon::translatedFormat()
    'date' => 'd F Y',
    'date_short' => 'd M Y',

    'not_found' => [
        'title' => 'Halaman tidak ditemukan',
        'label' => 'Error 404',
        'heading' => 'Stasiun ini',
        'muted' => 'tidak ada.',
        'lead' => 'Halaman yang kamu cari sudah pindah atau memang tidak pernah ada. Kembali ke rute utama, yuk.',
        'home' => 'Ke Beranda',
        'portfolio' => 'Lihat Portofolio',
    ],

    // Pencarian, filter, dan pengurutan di halaman daftar.
    'list' => [
        'search_label' => 'Kata kunci pencarian',
        'search_button' => 'Cari',
        'all_categories' => 'Semua kategori',
        'sort_label' => 'Urutkan',
        'reset' => 'Reset',
        'results' => ':count hasil untuk “:q”',
        'empty' => 'Tidak ada data yang cocok. Coba kata kunci atau kategori lain.',
        'sorts' => [
            'newest' => 'Terbaru',
            'oldest' => 'Terlama',
            'title_asc' => 'Judul A–Z',
            'title_desc' => 'Judul Z–A',
        ],
    ],
];
