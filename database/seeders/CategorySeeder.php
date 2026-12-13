<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Material;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            ['name' => 'Modul', 'description' => 'Materi pembelajaran yang disusun dalam bentuk modul.'],
            ['name' => 'Latihan', 'description' => 'Latihan soal dan aktivitas untuk menguji pemahaman.'],
        ];

        foreach ($categoriesData as $categoryData) {
            Category::updateOrCreate(
                ['name' => $categoryData['name']],
                $categoryData
            );
        }

        $categoriesToRemove = [
            'Slide Presentasi' => true,
            'Panduan Praktikum' => true,
            'Bank Soal & Evaluasi' => false,
        ];

        foreach (Category::whereIn('name', array_keys($categoriesToRemove))->get() as $category) {
            $materials = $category->materials()->get();

            if (! $categoriesToRemove[$category->name] && $materials->isNotEmpty()) {
                throw new \RuntimeException(
                    "Kategori {$category->name} masih digunakan oleh materi."
                );
            }

            foreach ($materials as $material) {
                $filePath = $material->file_path;
                $hasOtherReference = Material::where('file_path', $filePath)
                    ->where('id', '!=', $material->getKey())
                    ->exists();

                if ($filePath && ! $hasOtherReference) {
                    $disk = Storage::disk('public');
                    if ($disk->exists($filePath) && ! $disk->delete($filePath)) {
                        throw new \RuntimeException("Gagal menghapus file materi {$filePath}.");
                    }
                }

                $material->delete();
            }

            $category->delete();
        }
    }
}
