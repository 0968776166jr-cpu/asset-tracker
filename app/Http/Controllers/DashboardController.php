<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetStatusRequest;
use App\Models\Branch;
use App\Models\InventoryCount;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()->role === User::ROLE_EMPLOYEE) {
            return view('dashboard-employee');
        }

        $orgId = $request->user()->organization_id;

        $assets = Asset::where('organization_id', $orgId)->get();
        $active = $assets->where('status', '!=', 'disposed');

        $stats = [
            'assets' => $assets->count(),
            'branches' => Branch::where('organization_id', $orgId)->count(),
            'under_maintenance' => $assets->where('status', 'under_maintenance')->count(),
            'damaged' => $assets->where('status', 'damaged')->count(),
            'open_maintenance' => Maintenance::whereHas('asset', fn ($q) => $q->where('organization_id', $orgId))
                ->where('status', 'requested')->count(),
            'open_inventory' => InventoryCount::where('organization_id', $orgId)
                ->where('status', '!=', 'approved')->count(),
            'total_cost' => $active->sum('cost'),
            'total_book_value' => $active->sum('book_value'),
        ];

        $byCategory = collect(Asset::CATEGORIES)->map(fn ($label, $key) => [
            'label' => $label,
            'count' => $active->where('category', $key)->count(),
        ])->values();

        $maxCategory = (int) $byCategory->max('count');

        $recentMaintenance = Maintenance::whereHas('asset', fn ($q) => $q->where('organization_id', $orgId))
            ->with('asset')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'byCategory', 'maxCategory', 'recentMaintenance'));
    }
}
