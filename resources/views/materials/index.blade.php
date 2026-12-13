{{-- [FILE BARU] resources/views/materials/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Materi Pembelajaran')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="mb-1">📜 DAFTAR MATERI</h1>
        <div class="text-secondary">Kelola, cari, filter, dan unduh materi pembelajaran</div>
    </div>
    <div class="d-flex gap-2">
        <button type="button" id="btnViewTable" class="btn btn-primary">
            <i class="bi bi-table me-1"></i> TABEL
        </button>
        <button type="button" id="btnViewCards" class="btn btn-secondary">
            <i class="bi bi-grid-3x3-gap-fill me-1"></i> KARTU
        </button>
        <a href="{{ route('materials.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> TAMBAH MATERI
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">🔍 PENCARIAN & FILTER MATERI</div>
    <div class="card-body">
        <form id="filterForm" action="{{ route('materials.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="searchInput" class="form-label">CARI JUDUL / DESKRIPSI / FILE</label>
                <input type="text" id="searchInput" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Ketik kata kunci (live search)...">
            </div>

            <div class="col-md-2">
                <label for="subjectSelect" class="form-label">MATA PELAJARAN</label>
                <select id="subjectSelect" name="subject_id" class="form-select">
                    <option value="">Semua Mapel</option>
                    @foreach($subjects as $subj)
                        <option value="{{ $subj->id }}" {{ request('subject_id') == $subj->id ? 'selected' : '' }}>
                            {{ $subj->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="categorySelect" class="form-label">KATEGORI</label>
                <select id="categorySelect" name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="classSelect" class="form-label">KELAS</label>
                <select id="classSelect" name="class_level" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($classLevels as $value => $label)
                        <option value="{{ $value }}" {{ request('class_level') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="statusSelect" class="form-label">STATUS</label>
                <select id="statusSelect" name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="publish" {{ request('status') === 'publish' ? 'selected' : '' }}>Publish</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-funnel-fill me-1"></i> TERAPKAN FILTER
                </button>
                <a href="{{ route('materials.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> RESET
                </a>
            </div>
        </form>
    </div>
</div>

<div id="liveSearchPanel" class="card mb-4 d-none">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>⚡ HASIL LIVE SEARCH (AJAX)</span>
        <span id="liveSearchCount" class="badge bg-warning text-dark">0 DATA</span>
    </div>
    <div class="card-body">
        <div id="liveSearchResults" class="row g-3"></div>
    </div>
</div>

<div id="tableViewWrapper" class="card">
    <div class="card-header">📋 TABEL MATERI PEMBELAJARAN</div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>JUDUL & MAPEL</th>
                    <th>KATEGORI / KELAS</th>
                    <th>FILE</th>
                    <th>STATUS</th>
                    <th>STAT</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $index => $item)
                    @php
                        $ext = strtolower($item->file_type);
                        $fileIcon = match ($ext) {
                            'pdf' => 'bi-file-earmark-pdf-fill text-danger',
                            'doc', 'docx' => 'bi-file-earmark-word-fill text-primary',
                            'ppt', 'pptx' => 'bi-file-earmark-ppt-fill text-warning',
                            'xls', 'xlsx' => 'bi-file-earmark-excel-fill text-success',
                            'zip' => 'bi-file-earmark-zip-fill text-info',
                            default => 'bi-file-earmark-fill text-light',
                        };
                    @endphp
                    <tr>
                        <td>{{ $materials->firstItem() + $index }}</td>
                        <td>
                            <a href="{{ route('materials.show', $item) }}" style="font-size:1.3rem;font-weight:bold;">
                                {{ $item->title }}
                            </a>
                            <div class="text-secondary" style="font-size:1.05rem;">
                                {{ $item->subject?->name }} • Oleh: {{ $item->user?->name }}
                            </div>
                        </td>
                        <td>
                            <div>{{ $item->category?->name }}</div>
                            <span class="badge bg-secondary">{{ $item->class_level }}</span>
                        </td>
                        <td>
                            <div><i class="bi {{ $fileIcon }} me-1"></i> {{ $item->file_name }}</div>
                            <small class="text-secondary">{{ strtoupper($item->file_type) }} • {{ $item->formatted_size }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $item->status === 'publish' ? 'bg-publish' : 'bg-draft' }}">
                                {{ strtoupper($item->status) }}
                            </span>
                        </td>
                        <td style="font-size:1.05rem;">
                            <div>👁️ {{ $item->view_count }}</div>
                            <div>⬇️ {{ $item->download_count }}</div>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('materials.show', $item) }}" class="btn btn-primary btn-sm" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('materials.download', $item) }}" class="btn btn-success btn-sm" title="Unduh">
                                    <i class="bi bi-download"></i>
                                </a>
                                @can('update', $item)
                                    <a href="{{ route('materials.edit', $item) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endcan
                                @can('delete', $item)
                                    <form action="{{ route('materials.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus materi ini beserta filenya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary">
                            Belum ada data materi yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $materials->links() }}
        </div>
    </div>
</div>

<div id="cardsViewWrapper" class="row g-3 d-none">
    @forelse($materials as $item)
        <div class="col-md-6 col-xl-4">
            <div class="pq-panel p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="badge {{ $item->status === 'publish' ? 'bg-publish' : 'bg-draft' }}">
                            {{ strtoupper($item->status) }}
                        </span>
                        <span class="badge bg-secondary">{{ $item->class_level }}</span>
                    </div>
                    <h3 class="mb-2">{{ $item->title }}</h3>
                    <p class="text-secondary mb-2" style="font-size:1.1rem;">
                        {{ \Illuminate\Support\Str::limit($item->description, 100) ?: 'Tanpa deskripsi.' }}
                    </p>
                    <div class="mb-3" style="font-size:1.05rem;">
                        <div>📘 {{ $item->subject?->name }}</div>
                        <div>🏷️ {{ $item->category?->name }}</div>
                        <div>📎 {{ $item->file_name }} ({{ $item->formatted_size }})</div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-1 pt-2" style="border-top:2px solid var(--pq-border);">
                    <a href="{{ route('materials.show', $item) }}" class="btn btn-primary btn-sm">DETAIL</a>
                    <a href="{{ route('materials.download', $item) }}" class="btn btn-success btn-sm">UNDUH</a>
                    @can('update', $item)
                        <a href="{{ route('materials.edit', $item) }}" class="btn btn-warning btn-sm">EDIT</a>
                    @endcan
                    @can('delete', $item)
                        <form action="{{ route('materials.destroy', $item) }}" method="POST"
                              onsubmit="return confirm('Hapus materi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">HAPUS</button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="pq-panel p-4 text-center text-secondary">Belum ada materi untuk ditampilkan.</div>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnTable = document.getElementById('btnViewTable');
    const btnCards = document.getElementById('btnViewCards');
    const tableWrapper = document.getElementById('tableViewWrapper');
    const cardsWrapper = document.getElementById('cardsViewWrapper');

    btnTable.addEventListener('click', function () {
        tableWrapper.classList.remove('d-none');
        cardsWrapper.classList.add('d-none');
        btnTable.classList.replace('btn-secondary', 'btn-primary');
        btnCards.classList.replace('btn-primary', 'btn-secondary');
    });

    btnCards.addEventListener('click', function () {
        cardsWrapper.classList.remove('d-none');
        tableWrapper.classList.add('d-none');
        btnCards.classList.replace('btn-secondary', 'btn-primary');
        btnTable.classList.replace('btn-primary', 'btn-secondary');
    });

    const searchInput = document.getElementById('searchInput');
    const subjectSelect = document.getElementById('subjectSelect');
    const categorySelect = document.getElementById('categorySelect');
    const classSelect = document.getElementById('classSelect');
    const statusSelect = document.getElementById('statusSelect');
    const livePanel = document.getElementById('liveSearchPanel');
    const liveResults = document.getElementById('liveSearchResults');
    const liveCount = document.getElementById('liveSearchCount');

    let debounceTimer = null;

    function runLiveSearch() {
        const params = new URLSearchParams({
            search: searchInput.value.trim(),
            subject_id: subjectSelect.value,
            category_id: categorySelect.value,
            class_level: classSelect.value,
            status: statusSelect.value
        });

        const hasAnyFilter = searchInput.value.trim() !== '' ||
            subjectSelect.value !== '' ||
            categorySelect.value !== '' ||
            classSelect.value !== '' ||
            statusSelect.value !== '';

        if (!hasAnyFilter) {
            livePanel.classList.add('d-none');
            return;
        }

        fetch("{{ route('materials.live-search') }}?" + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(json => {
            livePanel.classList.remove('d-none');
            liveCount.textContent = json.count + ' HASIL';

            if (!json.data.length) {
                liveResults.innerHTML = '<div class="col-12 text-secondary">Tidak ada materi yang cocok.</div>';
                return;
            }

            liveResults.innerHTML = json.data.map(item => `
                <div class="col-md-6">
                    <div class="pq-panel p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge ${item.status === 'publish' ? 'bg-publish' : 'bg-draft'}">${item.status.toUpperCase()}</span>
                            <span class="badge bg-secondary">${item.class_level}</span>
                        </div>
                        <a href="${item.show_url}" style="font-size:1.25rem;font-weight:bold;">${item.title}</a>
                        <div class="text-secondary" style="font-size:1.05rem;">${item.subject} • ${item.category}</div>
                        <div class="mt-2 d-flex gap-2">
                            <a href="${item.show_url}" class="btn btn-primary btn-sm">DETAIL</a>
                            <a href="${item.download_url}" class="btn btn-success btn-sm">UNDUH (${item.download_count})</a>
                        </div>
                    </div>
                </div>
            `).join('');
        })
        .catch(() => {});
    }

    [searchInput, subjectSelect, categorySelect, classSelect, statusSelect].forEach(el => {
        el.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(runLiveSearch, 250);
        });
        el.addEventListener('change', runLiveSearch);
    });
});
</script>
@endpush