@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="mb-1">Tambah Kategori</h1>
        <p class="text-secondary mb-0">Buat kategori untuk mengelompokkan materi.</p>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">INFORMASI KATEGORI</div>
    <div class="card-body">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">NAMA KATEGORI *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="form-control" maxlength="100" required autofocus>
            </div>
            <div class="mb-4">
                <label for="description" class="form-label">DESKRIPSI</label>
                <textarea id="description" name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg"></i> Simpan kategori
                </button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
