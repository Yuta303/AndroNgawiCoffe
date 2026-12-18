<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalBeans = $user->beans()->count();
        $activeBeansCount = $user->beans()->where('status', 'aktif')->count();
        $totalRemainingGram = (float) $user->beans()->where('status', 'aktif')->sum('sisa_gram');
        $totalBrews = $user->brewLogs()->count();
        $favoriteBrewsCount = $user->brewLogs()->where('is_favorite', true)->count();
        $avgRating = $user->brewLogs()->avg('rating');

        $activeBeans = $user->beans()
            ->where('status', 'aktif')
            ->orderByDesc('roast_date')
            ->limit(4)
            ->get();

        $recentBrews = $user->brewLogs()
            ->with('bean')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', [
            'stats' => [
                'total_beans' => $totalBeans,
                'active_beans' => $activeBeansCount,
                'total_remaining_gram' => $totalRemainingGram,
                'total_brews' => $totalBrews,
                'favorite_brews' => $favoriteBrewsCount,
                'avg_rating' => $avgRating ? round((float) $avgRating, 1) : 0,
            ],
            'activeBeans' => $activeBeans,
            'recentBrews' => $recentBrews,
        ]);
    }
}
