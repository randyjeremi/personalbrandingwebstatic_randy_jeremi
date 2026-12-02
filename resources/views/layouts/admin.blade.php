<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Dashboard') — Admin {{ config('site.name') }}</title>
    <script>
        (function () {
            var t = null;
            try { t = localStorage.getItem('theme'); } catch (e) {}
            if (['light', 'dark', 'contrast'].indexOf(t) === -1) {
                t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><circle cx='16' cy='16' r='16' fill='%23111'/><text x='16' y='22' font-family='Arial' font-weight='700' font-size='16' text-anchor='middle' fill='white'>R</text></svg>">
</head>
<body class="admin">
    @php
        $menu = [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'letter' => 'D', 'color' => 'ink'],
            ['route' => 'admin.portfolios.index', 'match' => 'admin.portfolios.*', 'label' => 'Portofolio', 'letter' => 'P', 'color' => 'red'],
            ['route' => 'admin.technologies.index', 'match' => 'admin.technologies.*', 'label' => 'Teknologi', 'letter' => 'T', 'color' => 'blue'],
            ['route' => 'admin.blogs.index', 'match' => 'admin.blogs.*', 'label' => 'Blog', 'letter' => 'B', 'color' => 'green'],
            ['route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'label' => 'Kategori', 'letter' => 'K', 'color' => 'yellow'],
            ['route' => 'admin.comments.index', 'match' => 'admin.comments.*', 'label' => 'Komentar', 'letter' => 'C', 'color' => 'orange'],
            ['route' => 'admin.experiences.index', 'match' => 'admin.experiences.*', 'label' => 'Pengalaman', 'letter' => 'E', 'color' => 'pink'],
            ['route' => 'admin.social-links.index', 'match' => 'admin.social-links.*', 'label' => 'Media Sosial', 'letter' => 'S', 'color' => 'blue'],
            ['route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'label' => 'Pengaturan & Banner', 'letter' => '⚙', 'color' => 'ink'],
            ['route' => 'admin.password.edit', 'match' => 'admin.password.*', 'label' => 'Ganti Password', 'letter' => '🔒', 'color' => 'ink'],
        ];
    @endphp

    <input type="checkbox" id="nav-toggle" class="admin-nav-toggle" hidden>

    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar__brand">
            <span class="dot">R</span>
            <span><strong>{{ config('site.name') }}</strong><small>Panel pengelolaan</small></span>
        </a>

        <nav class="sidebar__nav" aria-label="Menu admin">
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}" @class(['is-active' => request()->routeIs($item['match'])])>
                    <span class="lb lb--{{ $item['color'] }}">{{ $item['letter'] }}</span>{{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="sidebar__foot">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn--ghost btn--block">Lihat website ↗</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn--ghost btn--block">Keluar</button>
            </form>
        </div>
    </aside>

    <label for="nav-toggle" class="sidebar-backdrop" aria-hidden="true"></label>

    <div class="admin-main">
        <header class="topbar">
            <label for="nav-toggle" class="topbar__menu" aria-label="Buka menu">☰</label>
            <div class="topbar__title">
                <p class="crumb">@yield('crumb', 'Admin')</p>
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
            <div class="topbar__actions">@yield('actions')</div>
        </header>

        <main class="content">
            <x-admin.flash />
            @yield('content')
        </main>
    </div>

    {{-- Dialog konfirmasi hapus (tidak memakai confirm() bawaan browser yang bisa diblokir). --}}
    <dialog class="confirm" id="confirm-dialog" aria-labelledby="confirm-title">
        <form method="dialog" class="confirm__box">
            <span class="lb lb--red" aria-hidden="true">!</span>
            <h2 id="confirm-title">Hapus data?</h2>
            <p id="confirm-message"></p>
            <div class="form-actions">
                <button value="cancel" class="btn btn--ghost" autofocus>Batal</button>
                <button value="ok" class="btn btn--danger-solid">Ya, hapus</button>
            </div>
        </form>
    </dialog>

    <script>
        // Konfirmasi sebelum menghapus data: form dengan atribut data-confirm baru dikirim setelah klik "Ya, hapus".
        (function () {
            var dialog = document.getElementById('confirm-dialog');
            var pending = null;

            document.addEventListener('submit', function (e) {
                var form = e.target;
                var msg = form.getAttribute('data-confirm');
                if (!msg || form.dataset.confirmed === '1') return;

                e.preventDefault();
                pending = form;
                document.getElementById('confirm-message').textContent = msg;
                dialog.returnValue = '';
                dialog.showModal();
            });

            dialog.addEventListener('close', function () {
                if (dialog.returnValue === 'ok' && pending) {
                    pending.dataset.confirmed = '1';
                    pending.submit();
                }
                pending = null;
            });

            // Klik di luar kotak = batal.
            dialog.addEventListener('click', function (e) {
                if (e.target === dialog) dialog.close('cancel');
            });
        })();
        // Pilih satu/lebih/semua baris untuk dihapus sekaligus.
        (function () {
            var bar = document.querySelector('[data-bulk]');
            if (!bar) return;

            var rows = Array.prototype.slice.call(document.querySelectorAll('[data-row-check]'));
            var checkAll = document.querySelector('[data-check-all]');
            var allInput = bar.querySelector('[data-bulk-all]');
            var everythingBtn = bar.querySelector('[data-bulk-select-everything]');
            var countEl = bar.querySelector('[data-bulk-count]');
            var total = parseInt(bar.dataset.total, 10) || 0;
            var label = bar.dataset.label;
            var lastClicked = null;

            if (!rows.length && checkAll) { checkAll.disabled = true; }

            function update() {
                var checked = rows.filter(function (r) { return r.checked; }).length;
                var everything = allInput.value === '1';
                var count = everything ? total : checked;

                rows.forEach(function (r) { r.closest('tr').classList.toggle('is-selected', r.checked); });
                if (checkAll) {
                    checkAll.checked = checked > 0 && checked === rows.length;
                    checkAll.indeterminate = checked > 0 && checked < rows.length;
                }

                countEl.textContent = count;
                bar.hidden = count === 0;
                // Tawarkan "pilih semua hasil" jika seluruh baris halaman ini sudah dicentang tapi masih ada di halaman lain.
                everythingBtn.hidden = everything || !(checked === rows.length && total > rows.length);
                bar.classList.toggle('is-everything', everything);
                bar.setAttribute('data-confirm', 'Yakin ingin menghapus ' + count + ' ' + label + '? Tindakan ini tidak bisa dibatalkan.');
            }

            function resetEverything() { allInput.value = '0'; }

            rows.forEach(function (row) {
                row.addEventListener('click', function (e) {
                    // Shift+klik: centang/hapus centang semua baris di antara klik terakhir dan baris ini.
                    if (e.shiftKey && lastClicked && lastClicked !== row) {
                        var a = rows.indexOf(lastClicked), b = rows.indexOf(row);
                        rows.slice(Math.min(a, b), Math.max(a, b) + 1).forEach(function (r) { r.checked = row.checked; });
                    }
                    lastClicked = row;
                });
                row.addEventListener('change', function () { resetEverything(); update(); });
            });

            if (checkAll) {
                checkAll.addEventListener('change', function () {
                    rows.forEach(function (r) { r.checked = checkAll.checked; });
                    resetEverything();
                    update();
                });
            }

            everythingBtn.addEventListener('click', function () {
                rows.forEach(function (r) { r.checked = true; });
                allInput.value = '1';
                update();
            });

            bar.querySelector('[data-bulk-clear]').addEventListener('click', function () {
                rows.forEach(function (r) { r.checked = false; });
                resetEverything();
                update();
            });

            update();
        })();

        // Pratinjau gambar sebelum diunggah.
        document.addEventListener('change', function (e) {
            var input = e.target;
            if (!input.matches('input[type=file][data-preview]') || !input.files[0]) return;
            var img = document.getElementById(input.dataset.preview);
            if (img) { img.src = URL.createObjectURL(input.files[0]); img.hidden = false; }
        });
    </script>
</body>
</html>
