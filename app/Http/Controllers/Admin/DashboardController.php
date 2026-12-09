<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index(): Response
    {
        $userCounts = User::query()
            ->selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $packageTotal = TourPackage::query()->count();
        $activePackages = TourPackage::query()->where('is_active', true)->count();

        $destinationTotal = Destination::query()->count();
        $activeDestinations = Destination::query()->where('is_active', true)->count();

        return Inertia::render('admin/Dashboard', [
            'stats' => [
                'totalUsers' => (int) $userCounts->sum(),
                'admins' => (int) $userCounts->get(UserRole::Admin->value, 0),
                'operators' => (int) $userCounts->get(UserRole::Operator->value, 0),
                'regularUsers' => (int) $userCounts->get(UserRole::User->value, 0),

                'totalPackages' => (int) $packageTotal,
                'activePackages' => (int) $activePackages,
                'draftPackages' => (int) ($packageTotal - $activePackages),

                'totalDestinations' => (int) $destinationTotal,
                'activeDestinations' => (int) $activeDestinations,
                'draftDestinations' => (int) ($destinationTotal - $activeDestinations),
            ],
            'recentUsers' => User::query()
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(['id', 'name', 'email', 'role', 'created_at']),
            'recentPackages' => TourPackage::query()
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(['id', 'title', 'location', 'duration_days', 'duration_nights', 'is_active', 'created_at']),
            'recentDestinations' => Destination::query()
                ->withCount('sections')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(['id', 'name', 'location', 'is_active', 'created_at']),
        ]);
    }
}