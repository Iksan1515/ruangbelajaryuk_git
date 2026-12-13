{{-- [FILE BARU] resources/views/materials/show.blade.php --}}
@extends('layouts.app')

@section('title', $material->title)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="mb-0">📖 DETAIL MATERI</h1>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('materials.download', $material) }}" class="btn btn-success">
            <i class="bi bi-download me-1"></i> UNDUH FILE ({{ $material->formatted_size }})
        </a>
        @can('update', $material)
            <a href="{{ route('materials.edit', $material) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-1"></i> EDIT
            </a>
        @endcan
        <a href="{{ route('materials.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> KEMBALI
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>INFORMASI MATERI</span>
                <span class="badge {{ $material->status === 'publish' ? 'bg-publish' : 'bg-draft' }}">
                    {{ strtoupper($material->status) }}
                </span>
            </div>
            <div class="card-body">
                <h2 class="mb-3">{{ $material->title }}</h2>
                <p style="font-size: 1.3rem;">{{ $material->description ?: 'Tidak ada deskripsi tambahan.' }}</p>

                <div class="row g-2 mt-3" style="font-size: 1.15rem;">
                    <div class="col-sm-6"><strong>Mapel:</strong> {{ $material->subject?->name }}</div>
                    <div class="col-sm-6"><strong>Kategori:</strong> {{ $material->category?->name }}</div>
                    <div class="col-sm-6"><strong>Kelas:</strong> {{ $material->class_level }}</div>
                    <div class="col-sm-6"><strong>Pengunggah:</strong> {{ $material->user?->name }}</div>
                    <div class="col-sm-6"><strong>Nama File:</strong> {{ $material->file_name }}</div>
                    <div class="col-sm-6"><strong>Tipe & Ukuran:</strong> {{ strtoupper($material->file_type) }} ({{ $material->formatted_size }})</div>
                    <div class="col-sm-6"><strong>Dilihat:</strong> {{ $material->view_count }} kali</div>
                    <div class="col-sm-6"><strong>Diunduh:</strong> {{ $material->download_count }} kali</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">🖥️ PRATINJAU DOKUMEN</div>
            <div class="card-body">
                @if($isPdf)
                    <iframe src="{{ $fileUrl }}" width="100%" height="520"
                            style="border: 3px solid var(--pq-border); background: #fff;"></iframe>
                @else
                    <div class="pq-panel p-4 text-center">
                        <div style="font-size: 2.5rem;">📁</div>
                        <div class="mt-2 mb-3">
                            Pratinjau langsung hanya tersedia untuk file <strong>PDF</strong>.
                            File ini berformat <strong>{{ strtoupper($material->file_type) }}</strong>.
                        </div>
                        <a href="{{ route('materials.download', $material) }}" class="btn btn-success">
                            <i class="bi bi-download me-1"></i> UNDUH {{ $material->file_name }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card gold">
            <div class="card-header">📱 QR CODE MATERI</div>
            <div class="card-body text-center">
                <div class="d-inline-block p-3 mb-3" style="background:#fff;border:3px solid #000;">
                    {!! $qrCodeSvg !!}
                </div>
                <div style="font-size:1.1rem;" class="mb-2">
                    Scan QR Code untuk membuka halaman materi ini:
                </div>
                <div class="text-break p-2" style="background:#070b18;border:2px solid var(--pq-border);font-size:1rem;">
                    {{ route('materials.show', $material) }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection