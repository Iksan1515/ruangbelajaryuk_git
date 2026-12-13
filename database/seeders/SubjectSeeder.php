<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjectsData = [
            ['code' => 'BIN', 'name' => 'Bahasa Indonesia', 'description' => 'Membaca, memahami, menulis, dan menyampaikan berbagai jenis teks.'],
            ['code' => 'PAI', 'name' => 'Pendidikan Agama Islam', 'description' => 'Pembelajaran agama Islam dan penguatan akhlak.'],
            ['code' => 'PKN', 'name' => 'Pendidikan Kewargaan', 'description' => 'Pembelajaran hak, kewajiban, dan kehidupan bermasyarakat.'],
        ];

        $subjects = [];
        foreach ($subjectsData as $subjectData) {
            $subjects[$subjectData['code']] = Subject::updateOrCreate(
                ['code' => $subjectData['code']],
                $subjectData
            );
        }

        $legacySubjectTargets = [
            'BIN-11' => 'BIN',
        ];

        foreach ($legacySubjectTargets as $legacyCode => $targetCode) {
            $legacySubject = Subject::where('code', $legacyCode)->first();
            if ($legacySubject && $legacySubject->id !== $subjects[$targetCode]->id) {
                Material::where('subject_id', $legacySubject->id)
                    ->update(['subject_id' => $subjects[$targetCode]->id]);
                $legacySubject->delete();
            }
        }

        $removedSubjectCodes = [
            'FIS-12', 'IPA', 'IPS', 'ING', 'SBD', 'PJOK',
            'INF', 'MTK', 'INF-10', 'MTK-11', 'RPL-12',
        ];
        foreach (Subject::whereIn('code', $removedSubjectCodes)->get() as $subject) {
            foreach ($subject->materials()->get() as $material) {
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

            $subject->delete();
        }
    }
}
