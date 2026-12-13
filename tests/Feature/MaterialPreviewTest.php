<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Material;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MaterialPreviewTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pdf_preview_uses_the_current_request_host(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('materials/preview.pdf', '%PDF-1.4');

        $user = User::create([
            'name' => 'Guru Pratinjau',
            'email' => 'guru.pratinjau@sekolah.test',
            'password' => Hash::make('password-aman'),
            'role' => 'guru',
        ]);
        $subject = Subject::create([
            'code' => 'TEST-PREVIEW',
            'name' => 'Materi Uji',
        ]);
        $category = Category::create([
            'name' => 'Kategori Uji Pratinjau',
        ]);
        $material = Material::create([
            'user_id' => $user->id,
            'subject_id' => $subject->id,
            'category_id' => $category->id,
            'title' => 'PDF Uji Pratinjau',
            'class_level' => 'VII',
            'file_path' => 'materials/preview.pdf',
            'file_name' => 'preview.pdf',
            'file_type' => 'pdf',
            'file_size' => 8,
            'status' => 'publish',
        ]);

        $response = $this->actingAs($user)
            ->get('http://127.0.0.1:8000/materials/' . $material->id);

        $response->assertOk()
            ->assertSee('src="http://127.0.0.1:8000/storage/materials/preview.pdf"', false);
    }
}
