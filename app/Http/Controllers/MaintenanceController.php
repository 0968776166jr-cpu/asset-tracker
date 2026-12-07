<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaintenanceController extends Controller
{
    private function orgId(Request $request)
    {
        return $request->user()->organization_id;
    }

    private function ensureSameOrg(Request $request, Maintenance $maintenance): void
    {
        abort_unless($maintenance->asset && $maintenance->asset->organization_id === $this->orgId($request), 404);
    }

    private function ensureRole(Request $request, string ...$roles): void
    {
        abort_unless(in_array($request->user()->role, $roles, true), 403, 'هذه الخطوة لدور آخر');
    }

    private function setAssetStatus(Maintenance $maintenance, string $status): void
    {
        $asset = $maintenance->asset;
        if ($asset && $asset->status !== 'disposed') {
            $asset->status = $status;
            $asset->save();
        }
    }

    /** الموظف يشوف طلباته بس، والمدير وأمين المخزن يشوفوا الكل (للعرض) */
    public function index(Request $request)
    {
        \App\Support\Badges::markSeen($request->user(), 'maintenance');
        $user = $request->user();

        $query = Maintenance::whereHas('asset', fn ($q) => $q->where('organization_id', $this->orgId($request)))
            ->with(['asset', 'requester'])
            ->latest();

        if ($user->role === User::ROLE_EMPLOYEE) {
            $query->where('requested_by', $user->id);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $items = $query->paginate(15)->withQueryString();

        return view('maintenance.index', compact('items'));
    }

    /** الموظف فقط يطلب صيانة */
    public function create(Request $request)
    {
        $this->ensureRole($request, User::ROLE_EMPLOYEE);

        return view('maintenance.create');
    }

    public function store(Request $request)
    {
        $this->ensureRole($request, User::ROLE_EMPLOYEE);
        $orgId = $this->orgId($request);

        $data = $request->validate([
            'asset_code' => ['required', 'string', 'max:50'],
            'fault_type' => ['required', Rule::in(Maintenance::FAULT_TYPES)],
            'description' => ['nullable', 'string'],
            'cost' => ['required', 'numeric', 'min:0'],
            'invoice_number' => ['required', 'string', 'max:100'],
        ], [
            'asset_code.required' => 'أدخل رمز الأصل',
            'fault_type.required' => 'نوع العطل مطلوب',
            'cost.required' => 'أدخل تكلفة الصيانة من الفاتورة',
            'invoice_number.required' => 'رقم الفاتورة مطلوب',
        ]);

        $asset = Asset::where('organization_id', $orgId)
            ->where('qr_code', trim($data['asset_code']))
            ->first();

        if (! $asset || $asset->status === 'disposed') {
            return back()->withInput()->with('error', 'الأصل غير موجود أو تم التخلص منه');
        }

        Maintenance::create([
            'asset_id' => $asset->id,
            'requested_by' => $request->user()->id,
            'fault_type' => $data['fault_type'],
            'description' => $data['description'] ?? null,
            'cost' => $data['cost'],
            'invoice_number' => $data['invoice_number'],
            'maintenance_date' => now()->toDateString(),
            'status' => 'requested',
        ]);

        return redirect()->route('maintenance.index')->with('success', 'تم إرسال طلب الصيانة للمدير للاعتماد');
    }

    /** المدير يعتمد الطلب، والأصل يتحول تلقائياً لتحت الصيانة */
    public function approve(Request $request, Maintenance $maintenance)
    {
        $this->ensureRole($request, User::ROLE_ADMIN);
        $this->ensureSameOrg($request, $maintenance);
        abort_unless($maintenance->status === 'requested', 403, 'الطلب ليس بانتظار الاعتماد');

        $maintenance->update(['status' => 'approved']);
        $this->setAssetStatus($maintenance, 'under_maintenance');

        return back()->with('success', 'تم اعتماد الطلب، والأصل أصبح تحت الصيانة');
    }

    /** الموظف صاحب الطلب يؤكد استلام الجهاز بعد الإصلاح */
    public function receive(Request $request, Maintenance $maintenance)
    {
        $this->ensureRole($request, User::ROLE_EMPLOYEE);
        $this->ensureSameOrg($request, $maintenance);
        abort_unless($maintenance->requested_by === $request->user()->id, 403, 'تأكيد الاستلام لصاحب الطلب فقط');
        abort_unless($maintenance->status === 'approved', 403, 'الجهاز ليس تحت الصيانة');

        $maintenance->update(['status' => 'received']);
        $this->setAssetStatus($maintenance, 'in_use');

        return back()->with('success', 'تم تأكيد الاستلام، والأصل أصبح قيد التشغيل');
    }
}
