<?php

/*
| Pesan validasi Bahasa Indonesia (hanya aturan yang dipakai di aplikasi ini).
| Aturan lain otomatis memakai pesan bahasa cadangan (Inggris).
*/

return [

    'alpha_dash' => ':Attribute hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
    'array' => ':Attribute harus berupa daftar.',
    'boolean' => ':Attribute harus bernilai ya atau tidak.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak ditemukan.',
    'image' => ':Attribute harus berupa gambar.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'max' => [
        'array' => ':Attribute maksimal berisi :max item.',
        'file' => 'Ukuran :attribute maksimal :max kilobyte.',
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'mimes' => ':Attribute harus berupa file bertipe: :values.',
    'min' => [
        'array' => ':Attribute minimal berisi :min item.',
        'file' => 'Ukuran :attribute minimal :min kilobyte.',
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'required' => ':Attribute wajib diisi.',
    'required_without' => ':Attribute wajib diisi jika :values kosong.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah dipakai, gunakan yang lain.',
    'uploaded' => ':Attribute gagal diunggah (kemungkinan file terlalu besar).',
    'url' => ':Attribute harus berupa URL yang valid (diawali http:// atau https://).',

    'custom' => [],

    'attributes' => [
        'name' => 'nama',
        'body' => 'komentar',
        'password' => 'password',
    ],

];
