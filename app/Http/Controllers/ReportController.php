<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCustody;
use App\Models\Branch;
use App\Models\InventoryCount;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public const TYPES = [
        'assets' => 'تقرير الأصول الإجمالي',
        'branches' => 'تقرير حسب الفرع',
        'damaged' => 'تقرير الأصول التالفة',
        'depreciation' => 'تقرير الإهلاك والقيمة الدفترية',
        'funding' => 'تقرير حسب مصدر التمويل والقيود',
        'inventory' => 'تقرير الجرد (الأصول المفقودة)',
        'custody' => 'تقرير العهد حسب الموظف',
    ];

    private function orgId(Request $request)
    {
        return $request->user()->organization_id;
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->isAdmin(), 403, 'التقارير للمدير فقط');
    }

    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        return view('reports.index', ['types' => self::TYPES]);
    }

    public function show(Request $request, string $type)
    {
        $this->ensureAdmin($request);
        abort_unless(array_key_exists($type, self::TYPES), 404);

        $orgId = $this->orgId($request);
        $branches = Branch::where('organization_id', $orgId)->orderBy('name')->get();
        $inventoryCounts = InventoryCount::where('organization_id', $orgId)->with('branch')->latest()->get();

        $sections = match ($type) {
            'assets' => $this->assetsReport($request),
            'branches' => $this->branchesReport($request, $branches),
            'damaged' => $this->damagedReport($request),
            'depreciation' => $this->depreciationReport($request),
            'funding' => $this->fundingReport($request),
            'inventory' => $this->inventoryReport($request, $inventoryCounts),
            'custody' => $this->custodyReport($request),
        };

        return view('reports.show', [
            'type' => $type,
            'title' => self::TYPES[$type],
            'sections' => $sections,
            'branches' => $branches,
            'inventoryCounts' => $inventoryCounts,
            'selectedCount' => $request->input('count_id'),
        ]);
    }

    /** الأصول بعد تطبيق الفلاتر (فرع، فئة، حالة) */
    private function filteredAssets(Request $request)
    {
        $q = Asset::where('organization_id', $this->orgId($request))->with('branch');

        if ($b = $request->input('branch_id')) {
            $q->where('branch_id', $b);
        }
        if ($c = $request->input('category')) {
            $q->where('category', $c);
        }
        if ($s = $request->input('status')) {
            $q->where('status', $s);
        }

        return $q->orderBy('name')->get();
    }

    private function money($value): string
    {
        return number_format((float) $value, 2);
    }

    private function assetsReport(Request $request): array
    {
        $assets = $this->filteredAssets($request);

        return [[
            'title' => 'قائمة الأصول',
            'columns' => ['الاسم', 'رمز QR', 'الفئة', 'الفرع', 'الحالة', 'التكلفة', 'القيمة الدفترية'],
            'rows' => $assets->map(fn ($a) => [
                $a->name,
                $a->qr_code,
                Asset::CATEGORIES[$a->category] ?? $a->category,
                $a->branch->name ?? '—',
                Asset::STATUSES[$a->status] ?? $a->status,
                $this->money($a->cost),
                $this->money($a->book_value),
            ])->values()->all(),
            'totals' => [
                'العدد: ' . $assets->count(), '', '', '', '',
                $this->money($assets->sum('cost')),
                $this->money($assets->sum('book_value')),
            ],
        ]];
    }

    private function branchesReport(Request $request, $branches): array
    {
        $assets = $this->filteredAssets($request)->where('status', '!=', 'disposed');

        $rows = $branches->map(function ($b) use ($assets) {
            $list = $assets->where('branch_id', $b->id);
            return [
                $b->name,
                $list->count(),
                $this->money($list->sum('cost')),
                $this->money($list->sum('book_value')),
            ];
        })->values()->all();

        return [[
            'title' => 'ملخص الأصول حسب الفرع',
            'columns' => ['الفرع', 'عدد الأصول', 'التكلفة', 'القيمة الدفترية'],
            'rows' => $rows,
            'totals' => ['الإجمالي', $assets->count(), $this->money($assets->sum('cost')), $this->money($assets->sum('book_value'))],
        ]];
    }

    private function damagedReport(Request $request): array
    {
        $assets = $this->filteredAssets($request)->where('status', 'damaged');

        return [[
            'title' => 'الأصول التالفة',
            'columns' => ['الاسم', 'رمز QR', 'الفئة', 'الفرع', 'التكلفة', 'القيمة الدفترية'],
            'rows' => $assets->map(fn ($a) => [
                $a->name,
                $a->qr_code,
                Asset::CATEGORIES[$a->category] ?? $a->category,
                $a->branch->name ?? '—',
                $this->money($a->cost),
                $this->money($a->book_value),
            ])->values()->all(),
            'totals' => ['العدد: ' . $assets->count(), '', '', '', $this->money($assets->sum('cost')), $this->money($assets->sum('book_value'))],
        ]];
    }

    private function depreciationReport(Request $request): array
    {
        $assets = $this->filteredAssets($request)->where('status', '!=', 'disposed');

        return [[
            'title' => 'الإهلاك والقيمة الدفترية (القسط الثابت)',
            'columns' => ['الاسم', 'التكلفة', 'العمر (سنة)', 'القيمة التخريدية', 'الإهلاك السنوي', 'مجمع الإهلاك', 'القيمة الدفترية'],
            'rows' => $assets->map(fn ($a) => [
                $a->name,
                $this->money($a->cost),
                $a->useful_life_years,
                $this->money($a->residual_value),
                $this->money($a->annualDepreciation()),
                $this->money($a->accumulated_depreciation),
                $this->money($a->book_value),
            ])->values()->all(),
            'totals' => [
                'الإجمالي', $this->money($assets->sum('cost')), '', '',
                $this->money($assets->sum(fn ($a) => $a->annualDepreciation())),
                $this->money($assets->sum('accumulated_depreciation')),
                $this->money($assets->sum('book_value')),
            ],
        ]];
    }

    private function fundingReport(Request $request): array
    {
        $assets = $this->filteredAssets($request)->where('status', '!=', 'disposed');

        $byAcquisition = collect(Asset::ACQUISITION_TYPES)->map(function ($label, $key) use ($assets) {
            $list = $assets->where('acquisition_type', $key);
            return [$label, $list->count(), $this->money($list->sum('cost')), $this->money($list->sum('book_value'))];
        })->values()->all();

        $byRestriction = collect(['unrestricted' => 'غير مقيد', 'restricted' => 'مقيد'])
            ->map(function ($label, $key) use ($assets) {
                $list = $assets->where('restriction_status', $key);
                return [$label, $list->count(), $this->money($list->sum('cost')), $this->money($list->sum('book_value'))];
            })->values()->all();

        $totals = ['الإجمالي', $assets->count(), $this->money($assets->sum('cost')), $this->money($assets->sum('book_value'))];

        return [
            [
                'title' => 'حسب طريقة الاقتناء (مصدر التمويل)',
                'columns' => ['الطريقة', 'عدد الأصول', 'التكلفة', 'القيمة الدفترية'],
                'rows' => $byAcquisition,
                'totals' => $totals,
            ],
            [
                'title' => 'حسب قيد المانح',
                'columns' => ['القيد', 'عدد الأصول', 'التكلفة', 'القيمة الدفترية'],
                'rows' => $byRestriction,
                'totals' => $totals,
            ],
        ];
    }

    private function inventoryReport(Request $request, $inventoryCounts): array
    {
        $count = $request->filled('count_id')
            ? $inventoryCounts->firstWhere('id', (int) $request->input('count_id'))
            : null;

        if (! $count) {
            return [];
        }

        $missing = $count->items()->where('found', false)->with('asset.custodies')->get();

        return [[
            'title' => 'الأصول غير الموجودة في جرد فرع: ' . $count->branch->name . ' (' . $count->count_date->format('Y-m-d') . ')',
            'columns' => ['الأصل', 'رمز QR', 'الحالة', 'آخر مسؤول عن العهدة'],
            'rows' => $missing->map(fn ($i) => [
                $i->asset->name,
                $i->asset->qr_code,
                Asset::STATUSES[$i->asset->status] ?? $i->asset->status,
                optional($i->asset->custodies->first())->name
                    ? $i->asset->custodies->first()->name . ' — ' . ($i->asset->custodies->first()->phone ?? '—')
                    : '—',
            ])->values()->all(),
            'totals' => ['العدد: ' . $missing->count(), '', '', ''],
        ]];
    }

    /** تقرير العهد: الأصول الحالية والمنقولة لكل موظف */
    private function custodyReport(Request $request): array
    {
        $assets = $this->filteredAssets($request);

        $records = AssetCustody::whereIn('asset_id', $assets->pluck('id'))
            ->with('asset')
            ->orderByDesc('assigned_at')
            ->get();

        $summary = $records
            ->groupBy(fn ($r) => $r->name . '|' . ($r->employee_number ?? ''))
            ->map(function ($list) {
                $first = $list->first();
                $current = $list->whereNull('released_at')->count();

                return [
                    $first->name,
                    $first->employee_number ?? '—',
                    $first->phone ?? '—',
                    $current,
                    $list->count() - $current,
                ];
            })
            ->values()
            ->all();

        $details = $records->map(fn ($r) => [
            $r->name,
            $r->employee_number ?? '—',
            $r->asset->name,
            $r->asset->qr_code,
            $r->assigned_at->format('Y-m-d'),
            $r->released_at ? $r->released_at->format('Y-m-d') : 'حالية',
        ])->values()->all();

        return [
            [
                'title' => 'ملخص العهد حسب الموظف',
                'columns' => ['المسؤول', 'الرقم الوظيفي', 'الهاتف', 'أصول حالية', 'أصول سابقة (منقولة)'],
                'rows' => $summary,
                'totals' => [
                    'الإجمالي', '', '',
                    $records->whereNull('released_at')->count(),
                    $records->whereNotNull('released_at')->count(),
                ],
            ],
            [
                'title' => 'تفاصيل العهد',
                'columns' => ['المسؤول', 'الرقم الوظيفي', 'الأصل', 'رمز QR', 'تاريخ الاستلام', 'تاريخ النقل'],
                'rows' => $details,
                'totals' => ['العدد: ' . $records->count(), '', '', '', '', ''],
            ],
        ];
    }
}
