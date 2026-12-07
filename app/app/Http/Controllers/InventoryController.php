<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Branch;
use App\Models\InventoryCount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    private function orgId(Request $request)
    {
        return $request->user()->organization_id;
    }

    /** فتح الجرد وإرساله واعتماده: المدير فقط */
    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->isAdmin(), 403, 'فتح الجرد واعتماده للمدير فقط');
    }

    /** العدّ الفعلي بالمسح: الموظف فقط */
    private function ensureCounter(Request $request): void
    {
        abort_unless($request->user()->role === User::ROLE_EMPLOYEE, 403, 'العدّ الفعلي للموظفين فقط');
    }

    private function ensureSameOrg(Request $request, InventoryCount $count): void
    {
        abort_unless($count->organization_id === $this->orgId($request), 404);
    }

    public function index(Request $request)
    {
        \App\Support\Badges::markSeen($request->user(), 'inventory');
        $counts = InventoryCount::where('organization_id', $this->orgId($request))
            ->with(['branch', 'creator'])
            ->withCount([
                'items',
                'items as found_count' => fn ($q) => $q->where('found', true),
            ])
            ->latest()
            ->paginate(15);

        return view('inventory.index', compact('counts'));
    }

    public function create(Request $request)
    {
        $this->ensureAdmin($request);

        $branches = Branch::where('organization_id', $this->orgId($request))->orderBy('name')->get();

        return view('inventory.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin($request);
        $orgId = $this->orgId($request);

        $data = $request->validate([
            'branch_id' => ['required', Rule::exists('branches', 'id')->where('organization_id', $orgId)],
            'notes' => ['nullable', 'string'],
        ], [
            'branch_id.required' => 'اختر الفرع المراد جرده',
        ]);

        $existing = InventoryCount::where('organization_id', $orgId)
            ->where('branch_id', $data['branch_id'])
            ->where('status', 'draft')
            ->first();

        if ($existing) {
            return redirect()->route('inventory.show', $existing)
                ->with('error', 'يوجد جرد مفتوح لهذا الفرع، أكمله أولاً');
        }

        $count = DB::transaction(function () use ($request, $orgId, $data) {
            $count = InventoryCount::create([
                'organization_id' => $orgId,
                'branch_id' => $data['branch_id'],
                'count_date' => now()->toDateString(),
                'created_by' => $request->user()->id,
                'status' => 'draft',
                'notes' => $data['notes'] ?? null,
            ]);

            $assets = Asset::where('organization_id', $orgId)
                ->where('branch_id', $data['branch_id'])
                ->where('status', '!=', 'disposed')
                ->get();

            $count->items()->createMany(
                $assets->map(fn ($a) => ['asset_id' => $a->id, 'found' => false])->all()
            );

            return $count;
        });

        return redirect()->route('inventory.show', $count)
            ->with('success', 'تم فتح الجرد. الموظف يبدأ العدّ بالمسح');
    }

    /**
     * ما يشوف كل مستخدم نفس الصفحة:
     * - الموظف: عدّاد فقط، ما يشوف قائمة الأصول المسجلة.
     * - أمين المخزن: ما يشوف التفاصيل قبل الاعتماد.
     * - المدير: يشوف كل شي (المسجّل والموجود والفروقات).
     */
    public function show(Request $request, InventoryCount $count)
    {
        $this->ensureSameOrg($request, $count);
        $user = $request->user();
        $count->load(['branch', 'creator']);

        if ($user->role === User::ROLE_EMPLOYEE) {
            return view('inventory.show', [
                'count' => $count,
                'mode' => 'counter',
                'scanned' => $count->items()->where('found', true)->count(),
            ]);
        }

        if (! $user->isAdmin() && $count->status !== 'approved') {
            return view('inventory.show', ['count' => $count, 'mode' => 'waiting']);
        }

        $count->load('items.asset');
        $items = $count->items->sortBy(fn ($i) => $i->asset->name)->values();
        $total = $items->count();
        $found = $items->where('found', true)->count();

        return view('inventory.show', [
            'count' => $count,
            'mode' => 'full',
            'items' => $items,
            'total' => $total,
            'found' => $found,
            'missing' => $total - $found,
        ]);
    }

    /** تسجيل أصل بمسح رمز QR (الموظف فقط) */
    public function scan(Request $request, InventoryCount $count)
    {
        $this->ensureCounter($request);
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'draft', 403, 'الجرد مغلق ولا يمكن المسح فيه');

        $data = $request->validate(['qr_code' => ['required', 'string', 'max:50']], [
            'qr_code.required' => 'امسح رمز الأصل',
        ]);

        $asset = Asset::where('organization_id', $this->orgId($request))
            ->where('qr_code', trim($data['qr_code']))
            ->first();

        if (! $asset) {
            return back()->with('error', 'رمز غير مسجل في النظام');
        }

        $item = $count->items()->where('asset_id', $asset->id)->first();

        if (! $item) {
            return back()->with('error', 'هذا الأصل لا ينتمي لأصول الفرع المجرود');
        }

        if ($item->found) {
            return back()->with('error', 'تم مسح هذا الأصل من قبل');
        }

        $item->update(['found' => true]);

        return back()->with('success', 'تم تسجيل الأصل');
    }

    /** إنهاء العدّ وإرساله للمدير: الموظف فقط */
    public function submit(Request $request, InventoryCount $count)
    {
        $this->ensureCounter($request);
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'draft', 403, 'هذا الجرد أُرسل من قبل');

        $count->update(['status' => 'submitted']);

        return redirect()->route('inventory.show', $count)
            ->with('success', 'تم إغلاق الجرد وإرساله للاعتماد');
    }

    /** المدير يرجّع الجرد للعدّ من جديد إذا فيه خطأ */
    public function reopen(Request $request, InventoryCount $count)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'submitted', 403, 'لا يمكن إعادة العدّ الآن');

        $count->update(['status' => 'draft']);

        return redirect()->route('inventory.show', $count)->with('success', 'تم إرجاع الجرد للعدّ');
    }

    /** اعتماد النتيجة: المدير فقط */
    public function approve(Request $request, InventoryCount $count)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'submitted', 403, 'لا يمكن اعتماد هذا الجرد الآن');

        $count->update(['status' => 'approved']);

        return redirect()->route('inventory.show', $count)->with('success', 'تم اعتماد نتيجة الجرد');
    }
}
