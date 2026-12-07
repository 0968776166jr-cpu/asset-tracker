<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Branch;
use App\Models\InventoryCount;
use App\Models\InventoryCountItem;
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

    private function ensureManager(Request $request): void
    {
        abort_unless(
            in_array($request->user()->role, [User::ROLE_ADMIN, User::ROLE_STOREKEEPER], true),
            403,
            'هذه العملية لمدير المنظمة وأمين المخزن فقط'
        );
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->isAdmin(), 403, 'اعتماد الجرد للمدير فقط');
    }

    private function ensureSameOrg(Request $request, InventoryCount $count): void
    {
        abort_unless($count->organization_id === $this->orgId($request), 404);
    }

    public function index(Request $request)
    {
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
        $this->ensureManager($request);

        $branches = Branch::where('organization_id', $this->orgId($request))->orderBy('name')->get();

        return view('inventory.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $this->ensureManager($request);
        $orgId = $this->orgId($request);

        $data = $request->validate([
            'branch_id' => ['required', Rule::exists('branches', 'id')->where('organization_id', $orgId)],
            'notes' => ['nullable', 'string'],
        ], [
            'branch_id.required' => 'اختر الفرع المراد جرده',
        ]);

        // جرد واحد مفتوح لكل فرع في نفس الوقت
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
            ->with('success', 'تم بدء الجرد وتحميل أصول الفرع');
    }

    public function show(Request $request, InventoryCount $count)
    {
        $this->ensureSameOrg($request, $count);
        $count->load(['branch', 'creator', 'items.asset']);

        $items = $count->items->sortBy(fn ($i) => $i->asset->name)->values();
        $total = $items->count();
        $found = $items->where('found', true)->count();
        $missing = $total - $found;

        return view('inventory.show', compact('count', 'items', 'total', 'found', 'missing'));
    }

    /** تسجيل أصل بمسح أو كتابة رمز QR */
    public function scan(Request $request, InventoryCount $count)
    {
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'draft', 403, 'الجرد مغلق ولا يمكن التعديل عليه');

        $data = $request->validate(['qr_code' => ['required', 'string', 'max:50']], [
            'qr_code.required' => 'أدخل رمز QR',
        ]);

        $asset = Asset::where('organization_id', $this->orgId($request))
            ->where('qr_code', trim($data['qr_code']))
            ->first();

        if (! $asset) {
            return back()->with('error', 'رمز QR غير مسجل في النظام');
        }

        $item = $count->items()->where('asset_id', $asset->id)->first();

        if (! $item) {
            return back()->with('error', 'هذا الأصل ليس ضمن أصول الفرع المجرود');
        }

        if ($item->found) {
            return back()->with('error', 'تم تسجيل هذا الأصل من قبل: ' . $asset->name);
        }

        $item->update(['found' => true]);

        return back()->with('success', 'تم تسجيل: ' . $asset->name);
    }

    /** تبديل حالة أصل يدوياً (للحالات التي لا يُقرأ فيها الرمز) */
    public function toggle(Request $request, InventoryCount $count, InventoryCountItem $item)
    {
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'draft', 403, 'الجرد مغلق ولا يمكن التعديل عليه');
        abort_unless($item->inventory_count_id === $count->id, 404);

        $item->update(['found' => ! $item->found]);

        return back()->with('success', 'تم تحديث حالة الأصل');
    }

    public function submit(Request $request, InventoryCount $count)
    {
        $this->ensureManager($request);
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'draft', 403, 'هذا الجرد أُرسل من قبل');

        $count->update(['status' => 'submitted']);

        return redirect()->route('inventory.show', $count)
            ->with('success', 'تم إرسال الجرد للاعتماد');
    }

    public function approve(Request $request, InventoryCount $count)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'submitted', 403, 'لا يمكن اعتماد هذا الجرد الآن');

        $count->update(['status' => 'approved']);

        return redirect()->route('inventory.index')->with('success', 'تم اعتماد نتيجة الجرد');
    }
}
