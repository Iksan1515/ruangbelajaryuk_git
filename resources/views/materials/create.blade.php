{{-- [FILE BARU] resources/views/materials/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Materi Pembelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>➕ TAMBAH MATERI</h1>
    <a href="{{ route('materials.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> KEMBALI
    </a>
</div>

<div class="card">
    <div class="card-header">FORM UNGGAH MATERI BARU (MAKS 10 MB)</div>
    <div class="card-body">
        <form action="{{ route('materials.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="subject_id" class="form-label">MATA PELAJARAN *</label>
                    <select id="subject_id" name="subject_id" class="form-select" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="category_id" class="form-label">KATEGORI MATERI *</label>
                    <select id="category_id" name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-8">
                    <label for="title" class="form-label">JUDUL MATERI *</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}"
                           class="form-control" placeholder="Contoh: Modul Laravel MVC & Eloquent" required>
                </div>

                <div class="col-md-4">
                    <label for="class_level" class="form-label">KELAS / TINGKAT *</label>
                    <select id="class_level" name="class_level" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($classLevels as $value => $label)
                            <option value="{{ $value }}" {{ old('class_level') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">DESKRIPSI MATERI</label>
                    <textarea id="description" name="description" rows="4" class="form-control"
                              placeholder="Ringkasan isi materi pembelajaran...">{{ old('description') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label for="file" class="form-label">FILE MATERI (PDF, DOCX, PPTX, XLSX, ZIP - MAX 10MB) *</label>
                    <input type="file" id="file" name="file" class="form-control"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip" required>
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">STATUS PUBLIKASI *</label>
                    <select id="status" name="status" class="form-select" required>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>DRAFT</option>
                        <option value="publish" {{ old('status', 'publish') === 'publish' ? 'selected' : '' }}>PUBLISH</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i> SIMPAN MATERI
                </button>
                <a href="{{ route('materials.index') }}" class="btn btn-secondary">BATAL</a>
            </div>
        </form>
    </div>
</div>
@endsection