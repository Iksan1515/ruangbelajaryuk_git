@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="task-dashboard">
    <div class="task-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Kelola materi, lihat progres, dan pantau aktivitas pembelajaran.</p>
        </div>
        <div class="task-heading-actions">
            <a class="task-primary" href="{{ route('materials.create') }}"><i class="bi bi-plus-lg"></i> Tambah Materi</a>
            <a class="task-secondary" href="{{ route('reports.index') }}"><i class="bi bi-upload"></i> Laporan</a>
        </div>
    </div>

    <section class="task-stat-grid" aria-label="Ringkasan">
        <article class="task-stat task-stat-featured">
            <div class="task-stat-title"><span>Total Materi</span><i class="bi bi-arrow-up-right"></i></div>
            <strong>{{ number_format($totalMaterials) }}</strong>
            <small><b><i class="bi bi-arrow-up-short"></i> Koleksi</b> pembelajaran</small>
        </article>
        <article class="task-stat">
            <div class="task-stat-title"><span>Mata Pelajaran</span><i class="bi bi-arrow-up-right"></i></div>
            <strong>{{ number_format($totalSubjects) }}</strong>
            <small><b>{{ number_format($totalCategories) }}</b> kategori materi</small>
        </article>
        <article class="task-stat">
            <div class="task-stat-title"><span>Materi Terpublikasi</span><i class="bi bi-arrow-up-right"></i></div>
            <strong>{{ number_format($latestMaterials->where('status', 'publish')->count()) }}</strong>
            <small><b>Aktif</b> dapat diunduh</small>
        </article>
        <article class="task-stat">
            <div class="task-stat-title"><span>Total Unduhan</span><i class="bi bi-arrow-up-right"></i></div>
            <strong>{{ number_format($totalDownloadsAll) }}</strong>
            <small><b>{{ $level }}</b> level pengguna</small>
        </article>
    </section>

    <section class="task-content-grid">
        <article class="task-card task-analytics">
            <div class="task-card-heading">
                <h2>Analitik Materi</h2>
                <button type="button" aria-label="Opsi analitik"><i class="bi bi-three-dots"></i></button>
            </div>
            @php $analyticsBars = [72, 45, 58, 88, 64, 32, 78]; @endphp
            <div class="analytics-chart" aria-label="Grafik aktivitas materi">
                @foreach($analyticsBars as $index => $height)
                    <div class="analytics-column {{ $index === 3 ? 'active' : '' }}">
                        <span style="height: {{ $height }}%"></span>
                        <small>{{ ['Sen','Sel','Rab','Kam','Jum','Sab','Min'][$index] }}</small>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="task-card task-reminders">
            <div class="task-card-heading">
                <h2>Pengingat</h2>
                <a href="{{ route('materials.index') }}"><i class="bi bi-plus-lg"></i></a>
            </div>
            <div class="reminder-list">
                @forelse($latestMaterials->take(4) as $latest)
                    <a class="reminder-row" href="{{ route('materials.show', $latest) }}">
                        <span class="reminder-icon"><i class="bi bi-journal-text"></i></span>
                        <span><b>{{ \Illuminate\Support\Str::limit($latest->title, 28) }}</b><small>{{ $latest->created_at->diffForHumans() }}</small></span>
                    </a>
                @empty
                    <div class="reminder-empty">Belum ada pengingat materi.</div>
                @endforelse
            </div>
        </article>

        <article class="task-card task-team">
            <div class="task-card-heading">
                <h2>Materi Terbaru</h2>
                <a class="task-soft-link" href="{{ route('materials.index') }}">Semua materi</a>
            </div>
            <div class="team-list">
                @forelse($latestMaterials->take(4) as $index => $latest)
                    <a class="team-row" href="{{ route('materials.show', $latest) }}">
                        <span class="team-avatar team-{{ $index + 1 }}">{{ mb_substr($latest->title, 0, 1) }}</span>
                        <span class="team-copy"><b>{{ \Illuminate\Support\Str::limit($latest->title, 24) }}</b><small>{{ $latest->subject?->name ?? 'Tanpa mata pelajaran' }}</small></span>
                        <span class="team-status {{ $latest->status === 'publish' ? '' : 'draft' }}">{{ ucfirst($latest->status) }}</span>
                    </a>
                @empty
                    <div class="reminder-empty">Belum ada materi.</div>
                @endforelse
            </div>
        </article>

        <article class="task-card task-progress">
            <div class="task-card-heading">
                <h2>Progres Koleksi</h2>
            </div>
            <div class="progress-ring-wrap">
                <div class="progress-ring" style="--progress: {{ $xpPercent }}">
                    <span><b>{{ $xpPercent }}%</b><small>Progres level</small></span>
                </div>
                <div class="progress-legend">
                    <span><i class="done"></i> Materi aktif</span>
                    <span><i class="open"></i> Dalam proses</span>
                    <span><i class="pending"></i> Belum mulai</span>
                </div>
            </div>
        </article>

        <article class="task-card task-tracker">
            <div class="tracker-orb orb-one"></div>
            <div class="tracker-orb orb-two"></div>
            <div class="task-card-heading"><h2>Aktivitas Hari Ini</h2><span class="tracker-live"><i></i> Live</span></div>
            <div class="tracker-main">
                <div class="tracker-ring">
                    <div class="tracker-ring-inner">
                        <strong class="tracker-time" id="activityTimer"
                                data-started-at="{{ $activityStartedAt }}"
                                data-user-id="{{ auth()->id() }}">00:00:00</strong>
                        <span>Waktu belajar</span>
                    </div>
                </div>
                <div class="tracker-controls">
                    <button type="button" id="activityPlayPause" class="tracker-pause" aria-label="Jeda timer"><i class="bi bi-pause-fill"></i></button>
                    <button type="button" id="activityStop" class="tracker-stop" aria-label="Hentikan timer"><i class="bi bi-stop-fill"></i></button>
                </div>
            </div>
        </article>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const timer = document.getElementById('activityTimer');
        const playPause = document.getElementById('activityPlayPause');
        const stop = document.getElementById('activityStop');
        if (!timer || !playPause || !stop) return;

        const loginStartedAt = Number(timer.dataset.startedAt);
        const storagePrefix = `ruang-belajar-activity:${timer.dataset.userId}:`;
        const storedLoginStartedAt = sessionStorage.getItem(storagePrefix + 'login-started-at');
        let elapsedBeforeStart = 0;
        let resumedAt = loginStartedAt;
        let running = true;

        if (storedLoginStartedAt === String(loginStartedAt)) {
            const storedState = sessionStorage.getItem(storagePrefix + 'state');
            const storedElapsed = Number(sessionStorage.getItem(storagePrefix + 'elapsed'));
            elapsedBeforeStart = Number.isFinite(storedElapsed) && storedElapsed >= 0
                ? Math.floor(storedElapsed)
                : 0;
            running = storedState === 'running';
            resumedAt = running
                ? Number(sessionStorage.getItem(storagePrefix + 'resumed-at')) || loginStartedAt
                : loginStartedAt;
        } else {
            sessionStorage.setItem(storagePrefix + 'login-started-at', String(loginStartedAt));
            sessionStorage.setItem(storagePrefix + 'state', 'running');
            sessionStorage.setItem(storagePrefix + 'elapsed', '0');
            sessionStorage.setItem(storagePrefix + 'resumed-at', String(loginStartedAt));
        }

        function formatTime(value) {
            const hours = Math.floor(value / 3600);
            const minutes = Math.floor((value % 3600) / 60);
            const secs = value % 60;
            return [hours, minutes, secs].map(part => String(part).padStart(2, '0')).join(':');
        }

        function elapsedSeconds() {
            if (!running) return elapsedBeforeStart;

            return elapsedBeforeStart + Math.max(0, Math.floor((Date.now() - resumedAt) / 1000));
        }

        function saveState() {
            sessionStorage.setItem(storagePrefix + 'login-started-at', String(loginStartedAt));
            sessionStorage.setItem(storagePrefix + 'state', running ? 'running' : 'paused');
            sessionStorage.setItem(storagePrefix + 'elapsed', String(elapsedBeforeStart));
            sessionStorage.setItem(storagePrefix + 'resumed-at', String(resumedAt));
        }

        function render() {
            timer.textContent = formatTime(elapsedSeconds());
            playPause.innerHTML = running
                ? '<i class="bi bi-pause-fill"></i>'
                : '<i class="bi bi-play-fill"></i>';
            playPause.setAttribute('aria-label', running ? 'Jeda timer' : 'Lanjutkan timer');
            timer.closest('.task-tracker')?.classList.toggle('is-running', running);
        }

        function start() {
            if (running) return;

            resumedAt = Date.now();
            running = true;
            saveState();
            render();
        }

        function pause() {
            if (!running) return;

            elapsedBeforeStart = elapsedSeconds();
            running = false;
            saveState();
            render();
        }

        playPause.addEventListener('click', function () {
            running ? pause() : start();
        });

        stop.addEventListener('click', function () {
            elapsedBeforeStart = 0;
            running = false;
            saveState();
            render();
        });

        render();
        window.setInterval(render, 1000);
    })();
</script>
@endpush
