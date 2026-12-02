<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Masuk — Admin {{ config('site.name') }}</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login">
    <main class="login__card">
        <div class="login__badges" aria-hidden="true">
            <span class="lb lb--yellow">R</span><span class="lb lb--orange">J</span><span class="lb lb--red">A</span>
        </div>
        <h1>Masuk ke panel<br><span class="muted">pengelolaan.</span></h1>
        <p class="field__hint">Kelola portofolio, blog, pengalaman, media sosial, dan gambar banner.</p>

        <x-admin.flash />

        <form method="POST" action="{{ route('login') }}" class="stack-form">
            @csrf
            <x-admin.field name="email" label="Email" required>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </x-admin.field>
            <x-admin.field name="password" label="Password" required>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </x-admin.field>
            <label class="check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya</label>
            <button type="submit" class="btn btn--dark btn--block">Masuk</button>
        </form>

        <a href="{{ route('home') }}" class="login__back">← Kembali ke website</a>
    </main>
</body>
</html>
