@extends('layouts.app')

@section('title', 'Kategori Materi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="mb-1">Kategori Materi</h1>
        <p class="text-secondary mb-0">Kelola pengelompokan materi pembelajaran.</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Tambah kategori
    </a>
</div>

<div class="card">
    <div class="card-header">DAFTAR KATEGORI</div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>NAMA KATEGORI</th>
                    <th>DESKRIPSI</th>
                    <th>JUMLAH MATERI</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->description ?: '-' }}</td>
                        <td><span class="badge bg-secondary">{{ $category->materials_count }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm" aria-label="Edit {{ $category->name }}" title="Edit kategori">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($category->materials_count === 0)
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus {{ $category->name }}" title="Hapus kategori">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-secondary btn-sm" disabled
                                            title="Kategori masih digunakan oleh materi">
                                        <i class="bi bi-lock"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-4">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
