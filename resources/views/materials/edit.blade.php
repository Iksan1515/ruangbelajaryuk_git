{{-- [FILE BARU] resources/views/materials/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Materi Pembelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>✏️ EDIT MATERI</h1>
    <a href="{{ route('materials.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> KEMBALI
    </a>
</div>

<div class="card">
    <div class="card-header">PERBARUI MATERI: {{ $material->title }}</div>
    <div class="card-body">
        <form action="{{ route('materials.update', $material) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="subject_id" class="form-label">MATA PELAJARAN *</label>
                    <select id="subject_id" name="subject_id" class="form-select" required>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                {{ old('subject_id', $material->subject_id) == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="category_id" class="form-label">KATEGORI MATERI *</label>
                    <select id="category_id" name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $material->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-8">
                    <label for="title" class="form-label">JUDUL MATERI *</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $material->title) }}"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label for="class_level" class="form-label">KELAS / TINGKAT *</label>
                    @php
                        $selectedClassLevel = old('class_level', $material->class_level);
                        $selectedClassLevel = is_string($selectedClassLevel) ? $selectedClassLevel : '';
                    @endphp
                    <select id="class_level" name="class_level" class="form-select" required>
                        @if(!array_key_exists($selectedClassLevel, $classLevels))
                            <option value="{{ $selectedClassLevel }}" selected>{{ $selectedClassLevel }} — pilih kelas baru</option>
                        @else
                            <option value="">-- Pilih Kelas --</option>
                        @endif
                        @foreach($classLevels as $value => $label)
                            <option value="{{ $value }}" {{ $selectedClassLevel === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">DESKRIPSI MATERI</label>
                    <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $material->description) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label for="file" class="form-label">GANTI FILE MATERI (OPSIONAL — FILE LAMA AKAN DIHAPUS)</label>
                    <input type="file" id="file" name="file" class="form-control"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip">
                    <div class="text-secondary mt-1" style="font-size:1.05rem;">
                        File saat ini: <strong>{{ $material->file_name }}</strong> ({{ strtoupper($material->file_type) }}, {{ $material->formatted_size }})
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">STATUS PUBLIKASI *</label>
                    <select id="status" name="status" class="form-select" required>
                        <option value="draft" {{ old('status', $material->status) === 'draft' ? 'selected' : '' }}>DRAFT</option>
                        <option value="publish" {{ old('status', $material->status) === 'publish' ? 'selected' : '' }}>PUBLISH</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-square me-1"></i> SIMPAN PERUBAHAN
                </button>
                <a href="{{ route('materials.index') }}" class="btn btn-secondary">BATAL</a>
            </div>
        </form>
    </div>
</div>
@endsection