# Personal Branding Portfolio - Randy Jeremi

A multidisciplinary creative portfolio showcasing selected works in Graphic Design, UI/UX Design, Web Development, and Art Direction. Exploring the intersection of visual creativity, digital experiences, and technology through thoughtful design and creative experimentation.

---

Website personal branding berbasis **Laravel + MySQL**. Proyek ini adalah lanjutan **AFL-1** (website statis dengan data dummy di array) yang pada **AFL-2** diubah menjadi aplikasi **dinamis**: portofolio, blog, komentar, pengalaman kerja, kontak media sosial, foto profil, dan gambar banner kini disimpan di database dan dikelola lewat **halaman admin**.

**Konsep desain:** gaya *Swiss / signage subway* (tipografi grotesk besar, lencana bulat berwarna seperti simbol jalur kereta, panah tebal) digabung layout & motion ala studio desain modern. Tersedia **3 bahasa** (Indonesia, English, 中文) dan **3 tema** (Terang, Gelap, Kontras Tinggi).

---

## Daftar Isi

1. [Cara Menjalankan](#cara-menjalankan)
2. [Halaman Publik & Halaman Admin](#halaman-publik--halaman-admin)
3. [Desain Database & Relationship](#desain-database--relationship)
4. [Penerapan Fitur Laravel (AFL-2)](#penerapan-fitur-laravel-afl-2)
5. [Factory & Seeder](#factory--seeder)
6. [Upload Gambar](#upload-gambar)
7. [Validasi & Penanganan Error](#validasi--penanganan-error)
8. [Struktur Folder](#struktur-folder)
9. [Testing](#testing)
10. [Penggunaan AI](#penggunaan-ai)

---

## Cara Menjalankan

**Kebutuhan:** PHP 8.3+ (extension `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `openssl`), Composer, dan **MySQL 8** (atau MariaDB). Node.js tidak wajib karena CSS & JS ditulis langsung di `public/`.

```bash
git clone <url-repository>
cd personalbrandingwebstatic_randy_jeremi
composer install
cp .env.example .env
php artisan key:generate
```

1. Buat database MySQL kosong:
   ```sql
   CREATE DATABASE personal_branding CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Sesuaikan koneksi di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=personal_branding
   DB_USERNAME=root
   DB_PASSWORD=

   FILESYSTEM_DISK=public

   # Akun admin yang dibuat oleh seeder
   ADMIN_EMAIL=admin@randyjeremi.test
   ADMIN_PASSWORD=password
   ```
3. Jalankan migration + seeder, lalu hubungkan folder upload ke `public/`:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```
4. Buka **http://localhost:8000** (website publik) dan **http://localhost:8000/login** (admin) dengan email & password dari `ADMIN_EMAIL` / `ADMIN_PASSWORD` di `.env`. Tautan "Masuk admin" juga ada di menu dan footer website.

> **Keamanan admin:** semua halaman `/admin/*` wajib login (middleware `auth`), tidak ada halaman daftar akun, dan login dibatasi 5 percobaan per menit. Login tidak "diingat": sesi berakhir saat browser ditutup atau setelah 60 menit tidak aktif. Halaman admin tidak disimpan di cache browser, jadi setelah logout tombol *Back* tidak menampilkannya lagi. **Segera ganti password bawaan** lewat menu **Admin → Ganti Password**.

> **Upload sampai 5MB:** pastikan `php.ini` memiliki `upload_max_filesize = 6M` dan `post_max_size = 64M` (bawaan PHP hanya 2M).

### Menjalankan langsung dari GitHub (Codespaces)

Website ini butuh PHP + MySQL, jadi tidak bisa memakai GitHub Pages (yang hanya untuk file HTML statis). Sebagai gantinya repo ini sudah disiapkan untuk **GitHub Codespaces**, yang menjalankan PHP 8.4 dan MySQL 8.4 di server GitHub tanpa install apa pun di laptop:

1. Buka repository di GitHub → tombol hijau **Code** → tab **Codespaces** → **Create codespace on main**.
2. Tunggu ±3–5 menit. Script `.devcontainer/setup.sh` otomatis menjalankan `composer install`, membuat `.env`, `migrate`, `db:seed`, dan `storage:link`.
3. Website menyala di port **8000** dan terbuka otomatis (atau buka tab **PORTS** → port 8000 → ikon 🌐). Login admin memakai `ADMIN_EMAIL` / `ADMIN_PASSWORD` dari `.env`.
4. Agar link bisa dibuka orang lain (misalnya dosen), di tab **PORTS** klik kanan port 8000 → **Port Visibility → Public**.

> Codespace berhenti otomatis jika tidak dipakai ±30 menit; buka lagi dari menu Codespaces dan website menyala kembali dengan data yang sama.

> **Catatan:** `Dockerfile` & `render.yaml` adalah konfigurasi hosting dari AFL-1 dan belum menyertakan MySQL. Untuk deploy permanen, tambahkan database MySQL eksternal lalu isi variabel `DB_*` di environment hosting.

---

## Halaman Publik & Halaman Admin

### Halaman publik (pengunjung)

| Halaman | URL | Isi |
|---|---|---|
| Beranda | `/` | Profil, banner, 3 karya unggulan (`is_featured`), keahlian, 3 artikel terbaru |
| Tentang | `/about` | Profil, **pengalaman kerja dari database**, pendidikan, skills, penghargaan |
| Portofolio | `/portfolio` | Daftar karya + **search, filter kategori, sort, pagination** |
| Detail karya | `/portfolio/{slug}` | Carousel galeri, teknologi (klik untuk mencari), karya berikutnya |
| Blog | `/blog` | Daftar artikel + **search, filter kategori, sort, pagination**, jumlah komentar |
| Detail artikel | `/blog/{slug}` | Isi artikel, **komentar pembaca + form komentar**, artikel sebelum/sesudah, "baca juga" |
| Kontak | `/contact` | Email & **media sosial dari database** |

### Halaman pengelolaan (admin, wajib login)

| Menu | URL | Fitur |
|---|---|---|
| Dashboard | `/admin` | Ringkasan jumlah data, portofolio & komentar terbaru |
| Portofolio | `/admin/portfolios` | CRUD, upload cover + galeri, pilih/buat teknologi, search, filter, sort, pagination |
| Teknologi | `/admin/technologies` | CRUD teknologi/tools (relasi many-to-many dengan portofolio) |
| Blog | `/admin/blogs` | CRUD artikel, upload sampul, slug otomatis, artikel terjadwal, search, filter, sort, pagination |
| Kategori | `/admin/categories` | CRUD kategori blog (tidak bisa dihapus jika masih dipakai artikel) |
| Komentar | `/admin/comments` | Moderasi (cari & hapus) komentar pembaca |
| Pengalaman | `/admin/experiences` | CRUD pengalaman kerja di halaman Tentang (urutan, warna, tag) |
| Media Sosial | `/admin/social-links` | CRUD kontak media sosial (Kontak, menu, footer) |
| Pengaturan & Banner | `/admin/settings` | Ganti email kontak, **foto profil**, dan **gambar banner** Beranda/Tentang/Portofolio/Blog/Kontak |

Setiap halaman daftar admin memiliki: daftar data (tabel), tombol tambah, form tambah & edit, tombol edit & hapus (dengan konfirmasi), pencarian, pilihan pengurutan, pagination, dan pesan berhasil/gagal.

---

## Desain Database & Relationship

![EER Diagram database personal_branding](docs/erd-personal-branding.png)

Diagram di atas dibuat dengan **MySQL Workbench** (Database → Reverse Engineer dari database `personal_branding`); file modelnya ada di [`docs/erd-personal-branding.mwb`](docs/erd-personal-branding.mwb). Tabel bawaan Laravel (cache, jobs, sessions, migrations, dll.) tidak ditampilkan.

```
technologies ──< portfolio_technologies >── portfolios ──< portfolio_images
                     (pivot, many-to-many)

categories ──< blogs ──< blog_comments

experiences      social_links      settings (key-value)      users (admin)
```

| Tabel | Kolom penting | Keterangan |
|---|---|---|
| `technologies` | `name` (unique), `slug` (unique) | Tools/teknologi |
| `portfolios` | `title`, `slug` (unique), `client`, `role`, `category`, `summary`, `description`, `image` (nullable, path file), `color`, `variant`, `is_featured`, `published_at` (date) | Karya |
| `portfolio_technologies` | `portfolio_id` FK, `technology_id` FK, unique pasangan | Pivot many-to-many, `cascadeOnDelete` |
| `portfolio_images` | `portfolio_id` FK, `path`, `sort_order` | Galeri (one-to-many), `cascadeOnDelete` |
| `categories` | `name` (unique), `slug` (unique), `color` | Kategori blog |
| `blogs` | `category_id` FK, `title`, `slug` (unique), `excerpt`, `content` (longText, Markdown), `cover_image` (nullable), `read_time`, `published_at` (datetime) | Artikel; FK kategori `restrictOnDelete` |
| `blog_comments` | `blog_id` FK, `name`, `email` (nullable), `body` | Komentar (one-to-many), `cascadeOnDelete` |
| `experiences` | `title`, `organization`, `type`, `period`, `description`, `tags` (JSON), `color`, `sort_order` | Pengalaman kerja |
| `social_links` | `name`, `handle`, `url`, `letter`, `color`, `sort_order` | Kontak media sosial |
| `settings` | `key` (unique), `value` | Email, foto profil, banner |

**Relationship di Model** (`app/Models/`):

| Relasi | Kode |
|---|---|
| Portfolio ↔ Technology (many-to-many) | `Portfolio::technologies()` / `Technology::portfolios()` → `belongsToMany(..., 'portfolio_technologies')` |
| Portfolio → PortfolioImage (one-to-many) | `Portfolio::images()` → `hasMany` |
| Category → Blog (one-to-many) | `Category::blogs()` → `hasMany`, `Blog::category()` → `belongsTo` |
| Blog → BlogComment (one-to-many) | `Blog::comments()` → `hasMany`, `BlogComment::blog()` → `belongsTo` |

---

## Penerapan Fitur Laravel (AFL-2)

| Fitur | Lokasi | Penjelasan |
|---|---|---|
| **Migration** | `database/migrations/2026_12_01_*` | 10 file migration: tipe data, `nullable`, `unique`, index, dan foreign key (`constrained()->cascadeOnDelete()` / `restrictOnDelete()`). |
| **Model** | `app/Models/` | `Portfolio`, `Technology`, `PortfolioImage`, `Blog`, `Category`, `BlogComment`, `Experience`, `SocialLink`, `Setting`. Berisi `$fillable`, `casts()`, relationship, query scope, dan accessor (mis. `image_path`, `gallery`, `content_html`). |
| **Relationship** | Model di atas | many-to-many, one-to-many, belongs-to; dipakai dengan eager loading `with()` / `withCount()` untuk menghindari N+1 query. |
| **Factory** | `database/factories/` | `PortfolioFactory`, `BlogFactory`, `BlogCommentFactory`, `CategoryFactory`, `TechnologyFactory` memakai Faker. |
| **Seeder** | `database/seeders/` | Dipanggil berurutan dari `DatabaseSeeder`. |
| **CRUD** | `app/Http/Controllers/Admin/` | Resource controller (`Route::resource`) untuk portofolio, blog, kategori, teknologi, pengalaman, media sosial. |
| **Route Model Binding** | `routes/web.php` | `/portfolio/{portfolio:slug}` dan `/blog/{blog:slug}` → data dicari berdasarkan slug, otomatis 404 jika tidak ada. |
| **Search** | `scopeSearch()` di `Portfolio` & `Blog` | Portofolio: judul, ringkasan, deskripsi, klien, **nama teknologi** (`orWhereHas`). Blog: judul, ringkasan, isi, **nama kategori**. |
| **Sort** | `app/Models/Concerns/HasSortOptions.php` | Trait `scopeSorted()`: `newest`, `oldest` (tanggal publikasi) dan `title_asc`, `title_desc`. |
| **Pagination** | Controller + `resources/views/vendor/pagination/site.blade.php` | `paginate(9)` (publik) / `paginate(10)` (admin) + `withQueryString()` agar `q`, `sort`, `category` tetap terbawa saat pindah halaman. |
| **Upload** | `Admin/Concerns/ManagesUploads.php` | Simpan file ke disk `public`, hapus file lama saat diganti/dihapus. |
| **Validation** | `app/Http/Requests/PortfolioRequest.php`, `BlogRequest.php`, + `$request->validate()` di controller lain | Pesan Bahasa Indonesia di `lang/id/validation.php`. |
| **Auth** | `Admin/AuthController.php`, middleware `auth` & `guest` | Login sederhana; semua route `/admin/*` dilindungi. |
| **Blade & Components** | `resources/views/` | Publik: `<x-portfolio-card>`, `<x-blog-card>`, `<x-list-controls>`, `<x-page-banner>`, `<x-avatar>`, dll. Admin: `<x-admin.toolbar>`, `<x-admin.field>`, `<x-admin.image-input>`, `<x-admin.delete-button>`, `<x-admin.color-select>`, `<x-admin.flash>`. |
| **View Composer** | `app/Providers/AppServiceProvider.php` | Mengirim daftar media sosial ke `<x-navbar>` dan `<x-footer>` di semua halaman. |

**Alur data contoh (daftar portofolio):**
`GET /portfolio?q=figma&sort=title_asc` → `PortfolioController@index` → `Portfolio::with('technologies')->search('figma')->sorted('title_asc')->paginate(9)` → view `portfolio/index` → `<x-portfolio-card>` untuk setiap item → `{{ $projects->links() }}`.

---

## Factory & Seeder

`php artisan migrate:fresh --seed` menjalankan `DatabaseSeeder`, yang memanggil:

| Seeder | Isi | Jumlah |
|---|---|---|
| `UserSeeder` | Akun admin (dari `.env`) | 1 |
| `TechnologySeeder` | 18 teknologi nyata | 18 |
| `CategorySeeder` | Desain, Pengalaman, AI, Belajar, Tutorial | 5 |
| `PortfolioSeeder` | 6 karya asli (teks dari `lang/id/portfolio.php`, gambar disalin ke storage), **setiap karya punya teknologinya sendiri** | 6 |
| `BlogSeeder` | 5 artikel asli (dikonversi ke Markdown), **setiap artikel mendapat 1–8 komentar acak dari `BlogCommentFactory`** | 5 artikel, ±20 komentar |
| `ExperienceSeeder` | 4 pengalaman kerja | 4 |
| `SocialLinkSeeder` | LinkedIn, Behance, Instagram, Pinterest, GitHub | 5 |
| `SettingSeeder` | Email & foto profil | — |

Website hanya berisi **konten asli**; data dummy portofolio, artikel, dan teknologi sudah dihapus. `PortfolioFactory`, `BlogFactory`, dan `TechnologyFactory` tetap ada dan dipakai di feature test (misalnya membuat artikel tambahan untuk menguji pagination), sedangkan `BlogCommentFactory` mengisi komentar contoh.

> Database lama yang masih berisi data dummy bisa dibersihkan dengan `php artisan content:remove-dummy`. Perintah ini hanya menghapus data dummy hasil seeder (data yang kamu tambahkan sendiri lewat admin tidak disentuh), dan komentar di artikel dummy dipindahkan ke artikel asli.

---

## Upload Gambar

- **Validasi:** `image`, `mimes:jpg,jpeg,png,webp,avif,gif`, `max:5120` (5MB).
- **Lokasi:** `storage/app/public/{portfolios|blogs|settings}/` → diakses lewat `/storage/...` (`php artisan storage:link`).
- **Database** hanya menyimpan path, mis. `portfolios/abc123.webp`.
- **Edit tanpa memilih file baru** → gambar lama tetap dipakai. Ada checkbox "Hapus gambar ini" untuk menghapusnya.
- **Ganti gambar** → file lama dihapus dari storage (`ManagesUploads::replaceUpload()`).
- **Hapus data** → cover, seluruh galeri, dan foldernya ikut dihapus.
- Admin menampilkan **pratinjau** sebelum diunggah. Jika data tidak punya gambar, website menampilkan poster ilustrasi SVG.

## Validasi & Penanganan Error

- Semua form divalidasi di server; pesan tampil di bawah input (`<x-admin.field>`) + ringkasan di atas form.
- Input otomatis terisi kembali (`old()`) jika validasi gagal.
- Data tidak ditemukan → halaman **404** dengan desain website.
- Hapus data → **konfirmasi** (`data-confirm`) sebelum dikirim.
- Pesan berhasil/gagal memakai session flash (`<x-admin.flash>`).
- Kategori yang masih dipakai artikel tidak bisa dihapus (pesan error yang jelas).
- Isi artikel (Markdown) dikonversi dengan `Str::markdown()` dan **HTML mentah dibuang** (`html_input: strip`) untuk mencegah XSS.
- Form komentar dan login diberi batas percobaan (`throttle`).

---

## Struktur Folder

```
app/
├── Http/Controllers/          ← controller halaman publik
│   └── Admin/                 ← controller CRUD admin + Concerns/ManagesUploads
├── Http/Requests/             ← PortfolioRequest, BlogRequest (validasi)
├── Models/                    ← model + Concerns/HasSortOptions
└── helpers.php                ← site_email(), site_image()
database/
├── migrations/                ← struktur tabel
├── factories/                 ← data dummy (Faker)
└── seeders/                   ← data awal
resources/views/
├── layouts/app.blade.php      ← layout publik
├── layouts/admin.blade.php    ← layout admin
├── components/                ← komponen publik
├── components/admin/          ← komponen admin
├── admin/                     ← halaman admin
├── portfolio/, blog/          ← halaman daftar & detail publik
└── vendor/pagination/         ← tampilan pagination
public/css/style.css           ← styling publik
public/css/admin.css           ← styling admin
lang/{id,en,zh}/               ← teks antarmuka 3 bahasa
```

> Konten dari database (judul, deskripsi, artikel) disimpan dalam satu bahasa sesuai yang diketik di admin. Teks antarmuka (menu, tombol, label) tetap tersedia dalam 3 bahasa.

---

## Testing

```bash
php artisan test
```

Test memakai SQLite in-memory + `Storage::fake()` sehingga tidak menyentuh database MySQL atau file upload asli. Yang diuji: semua halaman di 3 bahasa, 404, jumlah minimum data seeder, proteksi login admin, CRUD portofolio + upload (gambar lama tetap saat edit, file terhapus saat data dihapus), penolakan file non-gambar & > 5MB, slug otomatis, search/sort/pagination, kategori yang dipakai tidak bisa dihapus, dan komentar pembaca.

---

## Penggunaan AI

Proyek ini dikerjakan dengan bantuan **Claude (Anthropic)** sebagai asisten:

- **AFL-1:** menganalisis referensi desain (gaya Swiss/subway) menjadi konsep visual, menyusun data profil dari LinkedIn ke dalam struktur array, serta membantu membuat fitur multi bahasa dan tema.
- **AFL-2:** membantu merancang skema database & relationship, menulis migration, model, factory, seeder, controller CRUD admin, form request, komponen Blade admin, fitur upload, search/sort/pagination, komentar, serta feature test; juga membantu instalasi MySQL di laptop.

Seluruh kode sudah saya pelajari dan dapat saya jelaskan, termasuk alur route → controller → model → view, cara kerja relationship & eager loading, query scope untuk search/sort, pagination dengan query string, serta pengelolaan file upload.

## Sumber Data

Profil, pengalaman, dan sertifikasi diambil dari profil LinkedIn Randy Jeremi. Enam proyek portofolio adalah karya asli; komentar adalah contoh yang dibuat oleh Factory.
