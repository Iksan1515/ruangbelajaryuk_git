{{-- [FILE BARU] resources/views/reports/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Laporan Materi Pembelajaran')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1>🖨️ LAPORAN MATERI (PDF)</h1>
    <a href="{{ route('reports.pdf', request()->query()) }}" class="btn btn-success">
        <i class="bi bi-file-earmark-pdf-fill me-1"></i> UNDUH PDF
    </a>
</div>

<div class="card mb-4">
    <div class="card-header">FILTER LAPORAN</div>
    <div class="card-body">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="subject_id" class="form-label">MATA PELAJARAN</label>
                <select id="subject_id" name="subject_id" class="form-select">
                    <option value="">Semua Mapel</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="category_id" class="form-label">KATEGORI</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="start_date" class="form-label">DARI TANGGAL</label>
                <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label for="end_date" class="form-label">SAMPAI TANGGAL</label>
                <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>

            <div class="col-12 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-search me-1"></i> TAMPILKAN PREVIEW
                </button>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">RESET</a>
                <a href="{{ route('reports.pdf', request()->query()) }}" class="btn btn-success">
                    <i class="bi bi-download me-1"></i> UNDUH PDF SESUAI FILTER
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">PREVIEW DATA LAPORAN ({{ $materials->count() }} MATERI)</div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>JUDUL MATERI</th>
                    <th>MAPEL</th>
                    <th>KATEGORI</th>
                    <th>KELAS</th>
                    <th>PENGAJAR</th>
                    <th>STATUS</th>
                    <th>UNDUH</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $i => $mat)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $mat->title }}</td>
                        <td>{{ $mat->subject?->name }}</td>
                        <td>{{ $mat->category?->name }}</td>
                        <td>{{ $mat->class_level }}</td>
                        <td>{{ $mat->user?->name }}</td>
                        <td><span class="badge {{ $mat->status === 'publish' ? 'bg-publish' : 'bg-draft' }}">{{ strtoupper($mat->status) }}</span></td>
                        <td>{{ $mat->download_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">Tidak ada data materi untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection