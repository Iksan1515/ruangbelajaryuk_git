<?php
// [FILE BARU] app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialLog;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $activityStartedAt = $request->session()->get('activity_started_at');

        if (! $activityStartedAt) {
            $activityStartedAt = now()->valueOf();
            $request->session()->put('activity_started_at', $activityStartedAt);
        }

        $totalMaterials = Material::count();
        $totalSubjects = Subject::count();
        $totalCategories = Category::count();
        $totalDownloadsAll = (int) Material::sum('download_count');

        $userMaterialsCount = Material::where('user_id', $user->id)->count();
        $userDownloadsCount = (int) Material::where('user_id', $user->id)->sum('download_count');

        $xp = $userMaterialsCount * 100;
        $level = intdiv($xp, 500) + 1;
        $xpPercent = (int) round((($xp % 500) / 500) * 100);

        $rank = match (true) {
            $level >= 7 => 'Guru Master',
            $level >= 4 => 'Guru Kreatif',
            $level >= 2 => 'Guru Aktif',
            default => 'Guru Pemula',
        };

        $achievements = [
            [
                'icon' => '⚔️',
                'title' => 'Langkah Pertama',
                'desc' => 'Unggah minimal 1 materi pembelajaran.',
                'unlocked' => $userMaterialsCount >= 1,
            ],
            [
                'icon' => '📚',
                'title' => 'Kolektor Quest',
                'desc' => 'Kumpulkan minimal 5 materi pembelajaran.',
                'unlocked' => $userMaterialsCount >= 5,
            ],
            [
                'icon' => '🪙',
                'title' => 'Pencari Koin',
                'desc' => 'Raih minimal 10 total unduhan pada materi milikmu.',
                'unlocked' => $userDownloadsCount >= 10,
            ],
            [
                'icon' => '👑',
                'title' => 'Legend Level 3+',
                'desc' => 'Capai minimal Level 3 pada status hero.',
                'unlocked' => $level >= 3,
            ],
        ];

        $popularMaterials = Material::with(['subject', 'category'])
            ->where('status', 'publish')
            ->orderByDesc('download_count')
            ->take(5)
            ->get();

        $latestMaterials = Material::with(['subject', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $subjectsWithCounts = Subject::withCount('materials')->orderBy('name')->get();
        $chartSubjectLabels = $subjectsWithCounts->pluck('name')->values()->all();
        $chartSubjectCounts = $subjectsWithCounts->pluck('materials_count')->values()->all();

        $categoriesWithCounts = Category::withCount('materials')->orderBy('name')->get();
        $chartCategoryLabels = $categoriesWithCounts->pluck('name')->values()->all();
        $chartCategoryCounts = $categoriesWithCounts->pluck('materials_count')->values()->all();

        $chartTrendLabels = [];
        $chartTrendDownloads = [];
        $chartTrendViews = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartTrendLabels[] = $date->translatedFormat('d M');

            $chartTrendDownloads[] = MaterialLog::whereDate('created_at', $date)
                ->where('action', 'download')
                ->count();

            $chartTrendViews[] = MaterialLog::whereDate('created_at', $date)
                ->where('action', 'view')
                ->count();
        }

        return view('dashboard', compact(
            'totalMaterials',
            'totalSubjects',
            'totalCategories',
            'totalDownloadsAll',
            'userMaterialsCount',
            'userDownloadsCount',
            'xp',
            'level',
            'xpPercent',
            'rank',
            'achievements',
            'popularMaterials',
            'latestMaterials',
            'chartSubjectLabels',
            'chartSubjectCounts',
            'chartCategoryLabels',
            'chartCategoryCounts',
            'chartTrendLabels',
            'chartTrendDownloads',
            'chartTrendViews',
            'activityStartedAt'
        ));
    }
}