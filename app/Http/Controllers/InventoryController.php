<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Branch;
use App\Models\InventoryCount;
use App\Models\InventoryException;
use App\Models\User;
use App\Support\Badges;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    private function orgId(Request $request)
    {
        return $request->user()->organization_id;
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->isAdmin(), 403, 'هذه العملية للمدير فقط');
    }

    private function ensureCounter(Request $request): void
    {
        abort_unless($request->user()->role === User::ROLE_EMPLOYEE, 403, 'العدّ الفعلي للموظفين فقط');
    }

    private function ensureSameOrg(Request $request, InventoryCount $count): void
    {
        abort_unless($count->organization_id === $this->orgId($request), 404);
    }

    /** الموظف وأمين المخزن يشوفوا جرد فرعهم بس، والمدير يشوف الكل */
    private function ensureVisibleTo(Request $request, InventoryCount $count): void
    {
        $this->ensureSameOrg($request, $count);

        if (! $request->user()->isAdmin()) {
            abort_unless($count->branch_id === $request->user()->branch_id, 404);
        }
    }

    public function index(Request $request)
    {
        Badges::markSeen($request->user(), 'inventory');

        $user = $request->user();
        $hidden = DB::table('inventory_count_hides')->where('user_id', $user->id)->pluck('inventory_count_id');

        $query = InventoryCount::where('organization_id', $this->orgId($request))
            ->whereNotIn('id', $hidden)
            ->with(['branch', 'creator'])
            ->withCount([
                'items',
                'items as found_count' => fn ($q) => $q->where('found', true),
            ]);

        if ($user->role === User::ROLE_STOREKEEPER) {
            // أمين المخزن: يشوف نتيجة الجرد المعتمد لفرعه بس
            $query->where('status', 'approved')->where('branch_id', $user->branch_id);
        } elseif ($user->role === User::ROLE_EMPLOYEE) {
            $query->where('branch_id', $user->branch_id);
        }

        $counts = $query->latest()->paginate(15);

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

        // لا يُفتح جرد لفرع ما فيه موظف مسجل
        $hasCounter = User::where('organization_id', $orgId)
            ->where('branch_id', $data['branch_id'])
            ->where('role', User::ROLE_EMPLOYEE)
            ->exists();

        if (! $hasCounter) {
            return back()->withInput()->with(
                'error',
                'لا يمكن فتح الجرد: لا يوجد موظف مسجل في هذا الفرع. سجّل موظفاً للفرع أولاً من صفحة المستخدمون'
            );
        }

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
     * - الموظف: عدّاد فقط، ما يشوف قائمة الأصول.
     * - أمين المخزن: ما يشوف شي حتى يعتمد المدير النتيجة، وبعدها يشوف الفروقات.
     * - المدير: كل شي.
     */
    public function show(Request $request, InventoryCount $count)
    {
        $this->ensureVisibleTo($request, $count);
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
            'exceptions' => \App\Models\InventoryException::with('asset')
                ->where('inventory_count_id', $count->id)
                ->latest()
                ->get(),
        ]);
    }

    /** تسجيل أصل بمسح رمز QR (موظف الفرع فقط) */
    public function scan(Request $request, InventoryCount $count)
    {
        $this->ensureCounter($request);
        $this->ensureVisibleTo($request, $count);
        abort_unless($count->status === 'draft', 403, 'الجرد مغلق ولا يمكن المسح فيه');

        $data = $request->validate(['qr_code' => ['required', 'string', 'max:50']], [
            'qr_code.required' => 'امسح رمز الأصل',
        ]);

        $code = trim($data['qr_code']);
        $asset = Asset::where('organization_id', $this->orgId($request))
            ->where(fn ($w) => $w->where('qr_code', $code)->orWhere('serial_number', $code))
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

    /** الموظف ينهي العدّ ويرسله للمدير */
    public function submit(Request $request, InventoryCount $count)
    {
        $this->ensureCounter($request);
        $this->ensureVisibleTo($request, $count);
        abort_unless($count->status === 'draft', 403, 'هذا الجرد أُرسل من قبل');

        $count->update(['status' => 'submitted']);

        return redirect()->route('inventory.show', $count)
            ->with('success', 'تم إنهاء العدّ وإرساله للمدير للمراجعة');
    }

    /** المدير يعتمد النتيجة، وتظهر لأمين مخزن الفرع */
    public function approve(Request $request, InventoryCount $count)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'submitted', 403, 'لا يمكن اعتماد هذا الجرد الآن');

        $count->update(['status' => 'approved']);

        return redirect()->route('inventory.show', $count)->with('success', 'تم اعتماد نتيجة الجرد');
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

    /** إخفاء جرد معتمد من شاشة المستخدم فقط (البيانات تبقى محفوظة) */
    public function hide(Request $request, InventoryCount $count)
    {
        $this->ensureVisibleTo($request, $count);
        abort_unless($count->status === 'approved', 403, 'يمكن إخفاء الجرد بعد اعتماده فقط');

        DB::table('inventory_count_hides')->insertOrIgnore([
            'user_id' => $request->user()->id,
            'inventory_count_id' => $count->id,
        ]);

        return redirect()->route('inventory.index')->with('success', 'تم إخفاء الجرد من شاشتك');
    }

    /** حذف نهائي لجرد معتمد: المدير فقط */
    public function destroy(Request $request, InventoryCount $count)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $count);
        abort_unless($count->status === 'approved', 403, 'لا يمكن حذف جرد غير معتمد');

        $count->delete();

        return redirect()->route('inventory.index')->with('success', 'تم حذف الجرد نهائياً');
    }

    /** الموظف يبلّغ عن جهاز بالرقم التسلسلي (بدون ملصق، أو في فرع آخر، أو غير مسجل) */
    public function report(Request $request, InventoryCount $count)
    {
        $this->ensureCounter($request);
        $this->ensureVisibleTo($request, $count);
        abort_unless($count->status === 'draft', 403, 'الجرد مغلق');

        $data = $request->validate([
            'serial_number' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ], ['serial_number.required' => 'اكتب الرقم التسلسلي للجهاز']);

        $serial = trim($data['serial_number']);
        $orgId = $this->orgId($request);

        $asset = Asset::where('organization_id', $orgId)->where('serial_number', $serial)->first();

        if (! $asset) {
            InventoryException::create([
                'inventory_count_id' => $count->id,
                'serial_number' => $serial,
                'kind' => 'unregistered',
                'description' => $data['description'] ?? null,
                'reported_by' => $request->user()->id,
            ]);

            return back()->with('success', 'تم تسجيل البلاغ: الجهاز غير مسجل، وسيراجعه المدير');
        }

        $item = $count->items()->where('asset_id', $asset->id)->first();

        if (! $item) {
            InventoryException::create([
                'inventory_count_id' => $count->id,
                'asset_id' => $asset->id,
                'serial_number' => $serial,
                'kind' => 'other_branch',
                'description' => $data['description'] ?? null,
                'reported_by' => $request->user()->id,
            ]);

            return back()->with('success', 'تم تسجيل البلاغ: الجهاز مسجل في فرع آخر');
        }

        if ($item->found) {
            return back()->with('error', 'هذا الجهاز تم تسجيله من قبل');
        }

        $item->update(['found' => true]);

        InventoryException::create([
            'inventory_count_id' => $count->id,
            'asset_id' => $asset->id,
            'serial_number' => $serial,
            'kind' => 'no_label',
            'description' => $data['description'] ?? null,
            'reported_by' => $request->user()->id,
        ]);

        return back()->with('success', 'تم تسجيل الجهاز بالرقم التسلسلي، وسيُطلب ملصق QR جديد له');
    }

    /** أمين المخزن أو المدير يعالج الاستثناء بعد اعتماد الجرد */
    public function resolve(Request $request, InventoryCount $count, InventoryException $exception)
    {
        abort_unless(in_array($request->user()->role, [User::ROLE_ADMIN, User::ROLE_STOREKEEPER], true), 403, 'هذه المهام لأمين المخزن والمدير');
        $this->ensureVisibleTo($request, $count);
        abort_unless($exception->inventory_count_id === $count->id, 404);
        abort_unless($count->status === 'approved', 403, 'تُعالج المهام بعد اعتماد النتيجة');

        $data = $request->validate(['resolution_note' => ['nullable', 'string', 'max:500']]);

        $exception->update([
            'status' => 'resolved',
            'resolution_note' => $data['resolution_note'] ?? null,
        ]);

        return back()->with('success', 'تم تسجيل معالجة البند');
    }
}
