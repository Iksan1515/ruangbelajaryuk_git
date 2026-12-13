<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Ruang Belajar</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('ruang-belajar-theme');
            document.documentElement.setAttribute('data-theme', savedTheme === 'light' ? 'light' : 'dark');
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/pixel-quest.css') }}?v={{ filemtime(public_path('css/pixel-quest.css')) }}" rel="stylesheet">
</head>
<body class="auth-page">
<div class="auth-shell">
    <header class="auth-topbar">
        <a class="auth-brand" href="{{ route('login') }}" aria-label="Ruang Belajar">
            <span class="auth-brand-icon"><i class="bi bi-journal-richtext"></i></span>
            <span>
                <strong>RUANG BELAJAR</strong>
                <small>MATERI DIGITAL</small>
            </span>
        </a>
        <div class="auth-topbar-actions">
            <span class="auth-topbar-note">PORTAL PEMBELAJARAN</span>
            <button type="button" class="theme-toggle auth-theme-toggle" id="themeToggle" aria-label="Ganti tema" title="Ganti tema">
                <i class="bi bi-sun-fill theme-icon-light"></i>
                <i class="bi bi-moon-stars-fill theme-icon-dark"></i>
            </button>
        </div>
    </header>

    <main class="auth-main">
        <section class="auth-card" aria-labelledby="registerTitle">
            <div class="auth-form-panel">
                <div class="auth-eyebrow"><span></span> MULAI PERJALANAN</div>
                <h1 class="auth-title" id="registerTitle">Buat akun baru</h1>
                <p class="auth-subtitle">Bergabung dan mulai kelola materi pembelajaran Anda.</p>

                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" class="auth-form">
                    @csrf

                    <div class="auth-field">
                        <label for="name">Nama lengkap</label>
                        <div class="auth-input-wrap">
                            <i class="bi bi-person" aria-hidden="true"></i>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-control" placeholder="Nama lengkap" required autofocus autocomplete="name">
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="email">Alamat email</label>
                        <div class="auth-input-wrap">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control" placeholder="nama@sekolah.test" required autocomplete="email">
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="password">Kata sandi</label>
                        <div class="auth-input-wrap">
                            <i class="bi bi-lock" aria-hidden="true"></i>
                            <input type="password" id="password" name="password"
                                   class="form-control" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation">Konfirmasi kata sandi</label>
                        <div class="auth-input-wrap">
                            <i class="bi bi-shield-lock" aria-hidden="true"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                        </div>
                    </div>

                    <button type="submit" class="auth-submit">
                        Buat akun <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="auth-switch">
                    Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </p>
            </div>

            <aside class="auth-art-panel" aria-hidden="true">
                <div class="auth-art-orbit"></div>
                <div class="auth-art-glow"></div>
                <div class="auth-art-heading">
                    <span class="auth-art-mark"><i class="bi bi-stars"></i></span>
                    <span>RUANG UNTUK BERTUMBUH</span>
                </div>
                <div class="auth-art-copy">
                    <p>Temukan inspirasi baru.</p>
                    <h2>Satu langkah kecil<br>menuju pengetahuan.</h2>
                </div>
                <div class="auth-book-scene">
                    <span class="auth-book auth-book-bottom"></span>
                    <span class="auth-book auth-book-middle"></span>
                    <span class="auth-book auth-book-top"></span>
                    <span class="auth-open-book">
                        <span></span><span></span><i></i>
                    </span>
                    <span class="auth-book-spark auth-book-spark-one"><i class="bi bi-stars"></i></span>
                    <span class="auth-book-spark auth-book-spark-two"><i class="bi bi-stars"></i></span>
                </div>
                <div class="auth-art-caption">
                    <span>01</span>
                    <span>Belajar · Berbagi · Berkembang</span>
                </div>
            </aside>
        </section>
    </main>

    <footer class="auth-footer">Ruang Belajar <span>·</span> Sistem Informasi Pengelolaan Materi Pembelajaran</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const root = document.documentElement;
        const toggle = document.getElementById('themeToggle');

        if (toggle) {
            toggle.addEventListener('click', function () {
                const nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', nextTheme);
                localStorage.setItem('ruang-belajar-theme', nextTheme);
            });
        }
    })();
</script>
</body>
</html>
