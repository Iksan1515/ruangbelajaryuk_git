<?php
// [FILE BARU] app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Models\Subject;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $materials = $this->buildFilteredQuery($request)->latest()->get();
        $subjects = Subject::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('reports.index', compact('materials', 'subjects', 'categories'));
    }

    public function exportPdf(Request $request): Response
    {
        $materials = $this->buildFilteredQuery($request)->latest()->get();
        $selectedSubject = $request->filled('subject_id')
            ? Subject::find($request->integer('subject_id'))
            : null;
        $selectedCategory = $request->filled('category_id')
            ? Category::find($request->integer('category_id'))
            : null;

        $pdf = Pdf::loadView('reports.pdf', [
            'materials' => $materials,
            'selectedSubject' => $selectedSubject,
            'selectedCategory' => $selectedCategory,
            'printedAt' => now()->translatedFormat('d M Y H:i'),
            'printedBy' => auth()->user()->name,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-materi-' . now()->format('Y-m-d') . '.pdf');
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = Material::with(['subject', 'category', 'user']);

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->string('start_date')->toString());
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->string('end_date')->toString());
        }

        return $query;
    }
}