@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="profile-page">
    <header class="profile-page-heading">
        <div>
            <div class="profile-breadcrumb">
                <a href="{{ route('dashboard') }}">Portal Akademik</a>
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
                <span>Profil Saya</span>
            </div>
            <h1>Profil Saya</h1>
            <p>Kelola informasi akun dan lihat ringkasan aktivitas pembelajaran.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="profile-back-link">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke dashboard
        </a>
    </header>

    <div class="profile-layout">
        <div class="profile-overview-column">
            <section class="profile-card profile-identity-card" aria-label="Ringkasan profil">
                <div class="profile-identity">
                    <span class="profile-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <div class="profile-identity-copy">
                        <h2>{{ $user->name }}</h2>
                        <p>{{ $user->nip ? 'NIP: ' . $user->nip : 'Nomor induk belum ditambahkan' }}</p>
                        <div class="profile-badges">
                            <span class="profile-role">{{ ucfirst($user->role) }}</span>
                            <span class="profile-status"><i></i> Akun aktif</span>
                        </div>
                    </div>
                </div>

                <div class="profile-contact-list">
                    <div>
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <span>Email</span>
                        <strong>{{ $user->email }}</strong>
                    </div>
                    <div>
                        <i class="bi bi-person-vcard" aria-hidden="true"></i>
                        <span>NIP</span>
                        <strong>{{ $user->nip ?: 'Belum diisi' }}</strong>
                    </div>
                </div>
            </section>

            <section class="profile-card profile-summary-card" aria-labelledby="profileSummaryTitle">
                <h2 id="profileSummaryTitle">Ringkasan Aktivitas</h2>
                <div class="profile-stat-grid">
                    <div class="profile-stat">
                        <strong>{{ number_format($userMaterialsCount) }}</strong>
                        <span>Materi diunggah</span>
                    </div>
                    <div class="profile-stat">
                        <strong>{{ number_format($userDownloadsCount) }}</strong>
                        <span>Total unduhan</span>
                    </div>
                    <div class="profile-stat">
                        <strong>Level {{ $level }}</strong>
                        <span>{{ number_format($xp) }} XP terkumpul</span>
                    </div>
                </div>
                <div class="profile-level-progress">
                    <div><span>Progres ke level berikutnya</span><strong>{{ $xp % 500 }}/500 XP</strong></div>
                    <progress value="{{ $xp % 500 }}" max="500" aria-label="Progres XP menuju level berikutnya"></progress>
                </div>
            </section>
        </div>

        <section class="profile-card profile-details-card" aria-label="Detail profil">
            <div class="profile-tabs" role="tablist" aria-label="Informasi profil">
                <button class="profile-tab active" id="profile-tab-personal" data-bs-toggle="tab"
                        data-bs-target="#profile-pane-personal" type="button" role="tab"
                        aria-controls="profile-pane-personal" aria-selected="true">
                    Informasi Pribadi
                </button>
                <button class="profile-tab" id="profile-tab-academic" data-bs-toggle="tab"
                        data-bs-target="#profile-pane-academic" type="button" role="tab"
                        aria-controls="profile-pane-academic" aria-selected="false">
                    Aktivitas
                </button>
                <button class="profile-tab" id="profile-tab-security" data-bs-toggle="tab"
                        data-bs-target="#profile-pane-security" type="button" role="tab"
                        aria-controls="profile-pane-security" aria-selected="false">
                    Keamanan & Akun
                </button>
                <button class="profile-tab" id="profile-tab-preferences" data-bs-toggle="tab"
                        data-bs-target="#profile-pane-preferences" type="button" role="tab"
                        aria-controls="profile-pane-preferences" aria-selected="false">
                    Preferensi
                </button>
            </div>

            <div class="tab-content profile-tab-content">
                <section class="tab-pane fade show active" id="profile-pane-personal" role="tabpanel"
                         aria-labelledby="profile-tab-personal" tabindex="0">
                    <h2>Informasi Pribadi & Identitas</h2>
                    <dl class="profile-detail-list">
                        <div><dt>Nama lengkap</dt><dd>{{ $user->name }}</dd></div>
                        <div><dt>Alamat email</dt><dd>{{ $user->email }}</dd></div>
                        <div><dt>NIP</dt><dd>{{ $user->nip ?: 'Belum diisi' }}</dd></div>
                        <div><dt>Peran akun</dt><dd>{{ ucfirst($user->role) }}</dd></div>
                        <div><dt>Bergabung sejak</dt><dd>{{ $user->created_at?->translatedFormat('d F Y') ?? 'Tidak tersedia' }}</dd></div>
                    </dl>
                </section>

                <section class="tab-pane fade" id="profile-pane-academic" role="tabpanel"
                         aria-labelledby="profile-tab-academic" tabindex="0">
                    <h2>Aktivitas Pembelajaran</h2>
                    <p class="profile-panel-intro">Ringkasan kontribusi dan penggunaan materi dari akun Anda.</p>
                    <div class="profile-activity-grid">
                        <div><i class="bi bi-journal-richtext"></i><strong>{{ number_format($userMaterialsCount) }}</strong><span>Materi diunggah</span></div>
                        <div><i class="bi bi-download"></i><strong>{{ number_format($userDownloadsCount) }}</strong><span>Unduhan materi</span></div>
                        <div><i class="bi bi-stars"></i><strong>{{ number_format($xp) }} XP</strong><span>Level {{ $level }}</span></div>
                    </div>
                </section>

                <section class="tab-pane fade" id="profile-pane-security" role="tabpanel"
                         aria-labelledby="profile-tab-security" tabindex="0">
                    <h2>Keamanan & Akun</h2>
                    <p class="profile-panel-intro">Status dan informasi keamanan akun Anda.</p>
                    <dl class="profile-detail-list">
                        <div>
                            <dt>Status email</dt>
                            <dd>
                                <span class="profile-inline-status {{ $user->email_verified_at ? 'is-verified' : 'is-unverified' }}">
                                    <i class="bi {{ $user->email_verified_at ? 'bi-check-circle-fill' : 'bi-info-circle-fill' }}"></i>
                                    {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum diverifikasi' }}
                                </span>
                            </dd>
                        </div>
                        <div><dt>Jenis akun</dt><dd>{{ ucfirst($user->role) }}</dd></div>
                        <div><dt>Kata sandi</dt><dd>Tersimpan aman dan tidak ditampilkan</dd></div>
                    </dl>
                </section>

                <section class="tab-pane fade" id="profile-pane-preferences" role="tabpanel"
                         aria-labelledby="profile-tab-preferences" tabindex="0">
                    <h2>Preferensi Sistem</h2>
                    <p class="profile-panel-intro">Atur tampilan aplikasi sesuai kenyamanan Anda.</p>
                    <div class="profile-preference-row">
                        <span>
                            <strong>Tema tampilan</strong>
                            <small>Pilihan ini digunakan di seluruh halaman aplikasi.</small>
                        </span>
                        <select id="profileThemeSetting" class="profile-preference-select" aria-label="Pilih tema tampilan">
                            <option value="light">Terang</option>
                            <option value="dark">Gelap</option>
                        </select>
                    </div>
                </section>
            </div>
        </section>
    </div>
</div>
@endsection

@push('styles')
<style>
    .profile-page {
        --profile-ink: var(--lux-text);
        --profile-muted: var(--lux-muted);
        --profile-line: var(--lux-line);
        --profile-card: var(--lux-card);
        --profile-bg-soft: color-mix(in srgb, var(--lux-copper) 8%, var(--lux-card));
        --profile-accent: var(--lux-copper);
        --profile-accent-soft: color-mix(in srgb, var(--lux-copper) 14%, var(--lux-card));
        padding: 18px;
        border: 1px solid var(--profile-line);
        border-radius: 12px;
        background: var(--lux-bg);
        color: var(--profile-ink);
    }
    .profile-page .profile-page-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 20px;
    }
    .profile-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: var(--profile-muted);
        font-size: 10px;
    }
    .profile-breadcrumb a { color: var(--profile-muted); }
    .profile-breadcrumb span { color: var(--profile-ink); font-weight: 600; }
    .profile-breadcrumb i { font-size: 8px; }
    .profile-page .profile-page-heading h1 {
        margin: 0;
        color: var(--profile-ink) !important;
        font: 700 23px/1.2 var(--pq-font-body);
        letter-spacing: -.04em;
    }
    .profile-page .profile-page-heading p {
        margin: 6px 0 0;
        color: var(--profile-muted);
        font-size: 11px;
    }
    .profile-back-link {
        display: inline-flex;
        min-height: 36px;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border: 1px solid var(--profile-line);
        border-radius: 8px;
        background: var(--profile-card);
        color: var(--profile-ink) !important;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }
    .profile-layout {
        display: grid;
        grid-template-columns: minmax(270px, .92fr) minmax(0, 1.38fr);
        align-items: start;
        gap: 16px;
    }
    .profile-overview-column { display: grid; gap: 16px; }
    .profile-page .profile-card {
        min-width: 0;
        border: 1px solid var(--profile-line);
        border-radius: 11px;
        background: var(--profile-card);
        box-shadow: 0 4px 16px rgba(0, 0, 0, .08);
    }
    .profile-identity-card { padding: 20px; }
    .profile-identity {
        display: flex;
        align-items: center;
        gap: 13px;
    }
    .profile-avatar {
        display: grid;
        width: 58px;
        height: 58px;
        flex: 0 0 auto;
        place-items: center;
        border: 3px solid var(--profile-card);
        border-radius: 50%;
        background: linear-gradient(145deg, color-mix(in srgb, var(--lux-copper) 20%, var(--profile-card)), color-mix(in srgb, var(--lux-copper) 42%, var(--profile-card)));
        box-shadow: 0 0 0 1px var(--profile-line);
        color: var(--profile-ink);
        font: 700 23px var(--pq-font-title);
    }
    .profile-identity-copy { min-width: 0; }
    .profile-identity-copy h2 {
        margin: 0;
        color: var(--profile-ink) !important;
        font: 700 16px/1.35 var(--pq-font-body);
        letter-spacing: -.025em;
        overflow-wrap: anywhere;
    }
    .profile-identity-copy p {
        margin: 4px 0 8px;
        color: var(--profile-muted);
        font-size: 10px;
    }
    .profile-badges { display: flex; flex-wrap: wrap; gap: 6px; }
    .profile-role,
    .profile-status {
        display: inline-flex;
        min-height: 21px;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 20px;
        font-size: 8px;
        font-weight: 600;
    }
    .profile-role { background: var(--profile-accent-soft); color: var(--lux-copper-dark); }
    .profile-status { background: var(--profile-accent-soft); color: var(--lux-copper-dark); }
    .profile-status i { width: 6px; height: 6px; border-radius: 50%; background: var(--lux-copper); }
    .profile-contact-list {
        display: grid;
        gap: 0;
        margin-top: 18px;
        border-top: 1px solid var(--profile-line);
    }
    .profile-contact-list > div {
        display: grid;
        grid-template-columns: 17px 58px minmax(0, 1fr);
        align-items: center;
        gap: 8px;
        min-height: 37px;
        border-bottom: 1px solid var(--profile-line);
        font-size: 9px;
    }
    .profile-contact-list > div:last-child { border-bottom: 0; }
    .profile-contact-list i { color: var(--profile-accent); }
    .profile-contact-list span { color: var(--profile-muted); }
    .profile-contact-list strong {
        overflow-wrap: anywhere;
        color: var(--profile-ink);
        font-size: 9px;
        font-weight: 600;
    }
    .profile-summary-card { padding: 18px 20px; }
    .profile-summary-card h2,
    .profile-tab-content h2 {
        margin: 0;
        color: var(--profile-ink) !important;
        font: 700 13px/1.4 var(--pq-font-body);
        letter-spacing: -.015em;
    }
    .profile-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        margin-top: 15px;
    }
    .profile-stat {
        display: grid;
        align-content: start;
        gap: 4px;
        min-width: 0;
        padding: 0 10px;
        border-right: 1px solid var(--profile-line);
    }
    .profile-stat:first-child { padding-left: 0; }
    .profile-stat:last-child { padding-right: 0; border-right: 0; }
    .profile-stat strong {
        overflow: hidden;
        color: var(--profile-ink);
        font-size: 14px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .profile-stat span { color: var(--profile-muted); font-size: 8px; line-height: 1.4; }
    .profile-level-progress {
        padding-top: 13px;
        margin-top: 14px;
        border-top: 1px solid var(--profile-line);
    }
    .profile-level-progress > div {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: var(--profile-muted);
        font-size: 8px;
    }
    .profile-level-progress strong { color: var(--profile-ink); font-size: 8px; }
    .profile-level-progress progress {
        display: block;
        width: 100%;
        height: 6px;
        margin-top: 8px;
        overflow: hidden;
        appearance: none;
        border: 0;
        border-radius: 8px;
        background: var(--profile-line);
    }
    .profile-level-progress progress::-webkit-progress-bar { border-radius: 8px; background: var(--profile-line); }
    .profile-level-progress progress::-webkit-progress-value { border-radius: 8px; background: linear-gradient(90deg, var(--lux-copper-dark), var(--profile-accent)); }
    .profile-level-progress progress::-moz-progress-bar { border-radius: 8px; background: linear-gradient(90deg, var(--lux-copper-dark), var(--profile-accent)); }
    .profile-details-card { overflow: hidden; }
    .profile-tabs {
        display: flex;
        gap: 3px;
        padding: 0 14px;
        overflow-x: auto;
        border-bottom: 1px solid var(--profile-line);
        scrollbar-width: thin;
    }
    .profile-tab {
        position: relative;
        min-height: 48px;
        flex: 0 0 auto;
        padding: 0 12px;
        border: 0;
        background: transparent;
        color: var(--profile-muted);
        cursor: pointer;
        font: 500 9px var(--pq-font-body);
        white-space: nowrap;
    }
    .profile-tab::after {
        position: absolute;
        right: 10px;
        bottom: -1px;
        left: 10px;
        height: 2px;
        background: transparent;
        content: "";
    }
    .profile-tab:hover,
    .profile-tab.active { color: var(--profile-accent); }
    .profile-tab.active { font-weight: 700; }
    .profile-tab.active::after { background: var(--profile-accent); }
    .profile-tab:focus-visible { outline: 2px solid var(--profile-accent); outline-offset: -3px; }
    .profile-tab-content { padding: 19px 20px 21px; }
    .profile-panel-intro {
        margin: 7px 0 15px;
        color: var(--profile-muted);
        font-size: 9px;
        line-height: 1.5;
    }
    .profile-detail-list { margin: 13px 0 0; }
    .profile-detail-list > div {
        display: grid;
        grid-template-columns: minmax(115px, .72fr) minmax(0, 1.5fr);
        gap: 16px;
        padding: 11px 0;
        border-bottom: 1px solid var(--profile-line);
        font-size: 9px;
    }
    .profile-detail-list > div:last-child { border-bottom: 0; }
    .profile-detail-list dt { color: var(--profile-muted); font-weight: 400; }
    .profile-detail-list dd { margin: 0; color: var(--profile-ink); font-weight: 600; overflow-wrap: anywhere; }
    .profile-activity-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
    .profile-activity-grid > div {
        display: grid;
        min-height: 104px;
        align-content: center;
        justify-items: start;
        gap: 5px;
        padding: 12px;
        border: 1px solid var(--profile-line);
        border-radius: 8px;
        background: var(--profile-bg-soft);
    }
    .profile-activity-grid i { color: var(--profile-accent); font-size: 14px; }
    .profile-activity-grid strong { color: var(--profile-ink); font-size: 14px; }
    .profile-activity-grid span { color: var(--profile-muted); font-size: 8px; }
    .profile-inline-status { display: inline-flex; align-items: center; gap: 5px; }
    .profile-inline-status.is-verified { color: #70885d; }
    .profile-inline-status.is-unverified { color: var(--lux-copper-dark); }
    .profile-preference-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 0;
        border-top: 1px solid var(--profile-line);
        border-bottom: 1px solid var(--profile-line);
    }
    .profile-preference-row strong,
    .profile-preference-row small { display: block; }
    .profile-preference-row strong { color: var(--profile-ink); font-size: 10px; }
    .profile-preference-row small { margin-top: 4px; color: var(--profile-muted); font-size: 8px; }
    .profile-preference-select {
        min-width: 112px;
        min-height: 34px;
        padding: 6px 28px 6px 10px;
        border: 1px solid var(--profile-line);
        border-radius: 7px;
        background: var(--profile-card);
        color: var(--profile-ink);
        font: 500 9px var(--pq-font-body);
    }
    html[data-theme="dark"] .profile-page .profile-preference-select { color-scheme: dark; }
    html[data-theme="dark"] .profile-page .profile-preference-select option { background: var(--lux-card); color: var(--lux-text); }
    html[data-theme="light"] .profile-page .profile-preference-select { color-scheme: light; }
    html[data-theme="light"] .profile-page .profile-preference-select option { background: var(--lux-card); color: var(--lux-text); }
    @media (max-width: 991.98px) {
        .profile-layout { grid-template-columns: minmax(230px, .85fr) minmax(0, 1.15fr); }
        .profile-tabs { padding: 0 8px; }
        .profile-tab { padding: 0 8px; }
        .profile-tab-content { padding: 17px 16px; }
    }
    @media (max-width: 767.98px) {
        .profile-page { padding: 14px; }
        .profile-page .profile-page-heading { align-items: flex-start; }
        .profile-layout { grid-template-columns: 1fr; }
        .profile-overview-column { grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: stretch; }
        .profile-contact-list > div { grid-template-columns: 16px minmax(0, 1fr); }
        .profile-contact-list > div strong { grid-column: 2; }
        .profile-contact-list > div span { display: none; }
    }
    @media (max-width: 560px) {
        .profile-page { padding: 12px; }
        .profile-page .profile-page-heading { flex-direction: column; align-items: flex-start; }
        .profile-overview-column { grid-template-columns: 1fr; }
        .profile-activity-grid { grid-template-columns: 1fr; }
        .profile-activity-grid > div { min-height: 72px; }
        .profile-detail-list > div { grid-template-columns: minmax(95px, .8fr) minmax(0, 1.2fr); gap: 10px; }
    }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        const themeSelect = document.getElementById('profileThemeSetting');
        const pageThemeToggle = document.getElementById('themeToggle');
        const root = document.documentElement;

        if (!themeSelect) return;

        function syncThemeSelect() {
            themeSelect.value = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
        }

        themeSelect.addEventListener('change', function () {
            const theme = themeSelect.value === 'light' ? 'light' : 'dark';
            root.setAttribute('data-theme', theme);
            localStorage.setItem('ruang-belajar-theme', theme);
        });

        if (pageThemeToggle) pageThemeToggle.addEventListener('click', syncThemeSelect);
        syncThemeSelect();
    })();
</script>
@endpush
