<?php
// [FILE BARU] app/Http/Controllers/ProfileController.php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        $user = auth()->user();
        $userMaterialsCount = Material::where('user_id', $user->id)->count();
        $userDownloadsCount = (int) Material::where('user_id', $user->id)->sum('download_count');
        $xp = $userMaterialsCount * 100;
        $level = intdiv($xp, 500) + 1;

        return view('profile.show', compact(
            'user',
            'userMaterialsCount',
            'userDownloadsCount',
            'xp',
            'level'
        ));
    }
}