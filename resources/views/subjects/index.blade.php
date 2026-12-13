{{-- [FILE BARU] resources/views/subjects/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>📘 MATA PELAJARAN</h1>
    <a href="{{ route('subjects.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> TAMBAH MAPEL
    </a>
</div>

<div class="card">
    <div class="card-header">DAFTAR MATA PELAJARAN</div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>KODE</th>
                    <th>NAMA MAPEL</th>
                    <th>DESKRIPSI</th>
                    <th>JUMLAH MATERI</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                    <tr>
                        <td><span class="badge bg-primary">{{ $subject->code }}</span></td>
                        <td><strong>{{ $subject->name }}</strong></td>
                        <td>{{ $subject->description ?: '-' }}</td>
                        <td><span class="badge bg-secondary">{{ $subject->materials_count }} MATERI</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('subjects.destroy', $subject) }}" method="POST"
                                      onsubmit="return confirm('Hapus mata pelajaran ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">Belum ada mata pelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $subjects->links() }}</div>
    </div>
</div>
@endsection