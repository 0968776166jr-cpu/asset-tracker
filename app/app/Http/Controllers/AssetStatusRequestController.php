<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetStatusRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetStatusRequestController extends Controller
{
    private function orgId(Request $request)
    {
        return $request->user()->organization_id;
    }

    private function ensureSameOrg(Request $request, AssetStatusRequest $statusRequest): void
    {
        abort_unless($statusRequest->asset && $statusRequest->asset->organization_id === $this->orgId($request), 404);
    }

    public function index(Request $request)
    {
        \App\Support\Badges::markSeen($request->user(), 'asset-status');
        $user = $request->user();
        abort_unless(in_array($user->role, [User::ROLE_ADMIN, User::ROLE_EMPLOYEE], true), 403, 'هذه الصفحة للمدير والموظف');

        $query = AssetStatusRequest::whereHas('asset', fn ($q) => $q->where('organization_id', $this->orgId($request)))
            ->with(['asset', 'requester', 'decider'])
            ->latest();

        if ($user->role === User::ROLE_EMPLOYEE) {
            $query->where('requested_by', $user->id);
        }

        $items = $query->paginate(15);

        return view('asset-status.index', compact('items'));
    }

    /** الموظف يطلب تغيير حالة أصل إلى تالف أو تم التخلص منه */
    public function create(Request $request)
    {
        abort_unless($request->user()->role === User::ROLE_EMPLOYEE, 403, 'طلب تغيير الحالة للموظف فقط');

        return view('asset-status.create');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === User::ROLE_EMPLOYEE, 403, 'طلب تغيير الحالة للموظف فقط');

        $data = $request->validate([
            'asset_code' => ['required', 'string', 'max:50'],
            'target_status' => ['required', Rule::in(array_keys(AssetStatusRequest::TARGETS))],
            'reason' => ['required', 'string'],
        ], [
            'asset_code.required' => 'أدخل رمز الأصل',
            'target_status.required' => 'اختر الحالة المطلوبة',
            'reason.required' => 'اكتب سبب الطلب',
        ]);

        $asset = Asset::where('organization_id', $this->orgId($request))
            ->where('qr_code', trim($data['asset_code']))
            ->first();

        if (! $asset || $asset->status === 'disposed') {
            return back()->withInput()->with('error', 'الأصل غير موجود أو تم التخلص منه');
        }

        AssetStatusRequest::create([
            'asset_id' => $asset->id,
            'requested_by' => $request->user()->id,
            'target_status' => $data['target_status'],
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('asset-status.index')->with('success', 'تم إرسال الطلب للمدير للموافقة');
    }

    /** المدير يوافق، والحالة تتغير على الأصل */
    public function approve(Request $request, AssetStatusRequest $statusRequest)
    {
        abort_unless($request->user()->isAdmin(), 403, 'الموافقة للمدير فقط');
        $this->ensureSameOrg($request, $statusRequest);
        abort_unless($statusRequest->status === 'pending', 403, 'الطلب تم البت فيه من قبل');

        $asset = $statusRequest->asset;
        $asset->status = $statusRequest->target_status;
        $asset->save();

        $statusRequest->update([
            'status' => 'approved',
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
        ]);

        return back()->with('success', 'تمت الموافقة وتغيرت حالة الأصل');
    }

    public function reject(Request $request, AssetStatusRequest $statusRequest)
    {
        abort_unless($request->user()->isAdmin(), 403, 'الرفض للمدير فقط');
        $this->ensureSameOrg($request, $statusRequest);
        abort_unless($statusRequest->status === 'pending', 403, 'الطلب تم البت فيه من قبل');

        $statusRequest->update([
            'status' => 'rejected',
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
        ]);

        return back()->with('success', 'تم رفض الطلب، والحالة بقت كما هي');
    }
}
