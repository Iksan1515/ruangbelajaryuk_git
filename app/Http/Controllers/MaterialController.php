<?php
// [FILE DIUBAH] app/Http/Controllers/MaterialController.php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMaterialRequest;
use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialLog;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User|null $user */
        $user = $request->user();

        $query = Material::with(['subject', 'category', 'user']);

        if (! $user || ! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('status', 'publish');
                if ($user) {
                    $q->orWhere('user_id', $user->id);
                }
            });
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('class_level')) {
            $query->where('class_level', $request->string('class_level')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        /** @var LengthAwarePaginator $materials */
        $materials = $query->latest()->paginate(10);
        $materials->withQueryString();

        $subjects = Subject::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $classLevels = Material::CLASS_LEVELS;

        return view('materials.index', compact(
            'materials',
            'subjects',
            'categories',
            'classLevels'
        ));
    }

    public function liveSearch(Request $request): JsonResponse
    {
        /** @var User|null $user */
        $user = $request->user();

        $query = Material::with(['subject', 'category']);

        if (! $user || ! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('status', 'publish');
                if ($user) {
                    $q->orWhere('user_id', $user->id);
                }
            });
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('class_level')) {
            $query->where('class_level', $request->string('class_level')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $items = $query->latest()->take(10)->get()->map(function (Material $item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'subject' => $item->subject?->name ?? '-',
                'category' => $item->category?->name ?? '-',
                'class_level' => $item->class_level,
                'status' => $item->status,
                'download_count' => $item->download_count,
                'show_url' => route('materials.show', $item),
                'download_url' => route('materials.download', $item),
            ];
        });

        return response()->json([
            'count' => $items->count(),
            'data' => $items,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Material::class);

        $subjects = Subject::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $classLevels = Material::CLASS_LEVELS;

        return view('materials.create', compact('subjects', 'categories', 'classLevels'));
    }

    public function store(StoreMaterialRequest $request): RedirectResponse
    {
        $this->authorize('create', Material::class);

        $uploadedFile = $request->file('file');
        $originalName = $uploadedFile->getClientOriginalName();
        $extension = strtolower($uploadedFile->getClientOriginalExtension());
        $fileSize = (int) $uploadedFile->getSize();
        $storedPath = $uploadedFile->store('materials', 'public');

        $material = Material::create([
            'user_id' => $request->user()->id,
            'subject_id' => $request->integer('subject_id'),
            'category_id' => $request->integer('category_id'),
            'title' => $request->string('title')->toString(),
            'description' => $request->input('description'),
            'class_level' => $request->string('class_level')->toString(),
            'file_path' => $storedPath,
            'file_name' => $originalName,
            'file_type' => $extension,
            'file_size' => $fileSize,
            'status' => $request->string('status')->toString(),
            'view_count' => 0,
            'download_count' => 0,
        ]);

        $userMaterialCount = Material::where('user_id', $request->user()->id)->count();
        $redirect = redirect()->route('materials.show', $material)
            ->with('success', 'Materi "' . $material->title . '" berhasil diunggah (+100 XP)!');

        if ($userMaterialCount === 1) {
            $redirect->with('achievement', 'Langkah Pertama — Kamu berhasil mengunggah materi pertama!');
        } elseif ($userMaterialCount === 5) {
            $redirect->with('achievement', 'Kolektor Quest — Kamu telah mengumpulkan 5 materi pembelajaran!');
        }

        return $redirect;
    }

    public function show(Request $request, Material $material): View
    {
        $this->authorize('view', $material);

        $material->increment('view_count');

        MaterialLog::create([
            'material_id' => $material->id,
            'user_id' => $request->user()->id,
            'action' => 'view',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        $material->load(['subject', 'category', 'user']);

        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::disk('public');

        $isPdf = strtolower((string) $material->file_type) === 'pdf';
        $fileUrl = url('/storage/' . ltrim($material->file_path, '/'));
        $qrCodeSvg = QrCode::size(180)->generate(route('materials.show', $material));

        return view('materials.show', compact(
            'material',
            'isPdf',
            'fileUrl',
            'qrCodeSvg'
        ));
    }

    public function edit(Material $material): View
    {
        $this->authorize('update', $material);

        $subjects = Subject::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $classLevels = Material::CLASS_LEVELS;

        return view('materials.edit', compact('material', 'subjects', 'categories', 'classLevels'));
    }

    public function update(StoreMaterialRequest $request, Material $material): RedirectResponse
    {
        $this->authorize('update', $material);

        $data = [
            'subject_id' => $request->integer('subject_id'),
            'category_id' => $request->integer('category_id'),
            'title' => $request->string('title')->toString(),
            'description' => $request->input('description'),
            'class_level' => $request->string('class_level')->toString(),
            'status' => $request->string('status')->toString(),
        ];

        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::disk('public');

        if ($request->hasFile('file')) {
            if ($material->file_path && $publicDisk->exists($material->file_path)) {
                $publicDisk->delete($material->file_path);
            }

            $uploadedFile = $request->file('file');
            $data['file_path'] = $uploadedFile->store('materials', 'public');
            $data['file_name'] = $uploadedFile->getClientOriginalName();
            $data['file_type'] = strtolower($uploadedFile->getClientOriginalExtension());
            $data['file_size'] = (int) $uploadedFile->getSize();
        }

        $material->update($data);

        return redirect()->route('materials.show', $material)
            ->with('success', 'Materi "' . $material->title . '" berhasil diperbarui.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $this->authorize('delete', $material);

        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::disk('public');

        if ($material->file_path && $publicDisk->exists($material->file_path)) {
            $publicDisk->delete($material->file_path);
        }

        $title = $material->title;
        $material->delete();

        return redirect()->route('materials.index')
            ->with('success', 'Materi "' . $title . '" dan filenya berhasil dihapus.');
    }

    public function download(Request $request, Material $material): StreamedResponse|RedirectResponse|Response
    {
        $this->authorize('download', $material);

        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::disk('public');

        if (! $material->file_path || ! $publicDisk->exists($material->file_path)) {
            return back()->with('error', 'File materi tidak ditemukan di penyimpanan.');
        }

        $material->increment('download_count');

        MaterialLog::create([
            'material_id' => $material->id,
            'user_id' => $request->user()->id,
            'action' => 'download',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        return $publicDisk->download($material->file_path, $material->file_name);
    }
}