@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="mb-1">Edit Kategori</h1>
        <p class="text-secondary mb-0">Perbarui informasi kategori materi.</p>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">PERBARUI KATEGORI</div>
    <div class="card-body">
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">NAMA KATEGORI *</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $category->name) }}"
                       class="form-control" maxlength="100" required autofocus>
            </div>
            <div class="mb-4">
                <label for="description" class="form-label">DESKRIPSI</label>
                <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-lg"></i> Simpan perubahan
                </button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
