<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AssetController extends Controller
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
            'ليس لديك صلاحية لهذه العملية'
        );
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->isAdmin(), 403, 'هذه العملية للمدير فقط');
    }

    private function ensureSameOrg(Request $request, Asset $asset): void
    {
        abort_unless($asset->organization_id === $this->orgId($request), 404);
    }

    private function qrSvg(Asset $asset, int $size = 160): string
    {
        return QrCode::size($size)->margin(1)->generate(url('/assets/' . $asset->id));
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $isEmployee = $user->role === User::ROLE_EMPLOYEE;

        if ($isEmployee) {
            $code = trim((string) $request->input('q'));

            $assets = $code === ''
                ? Asset::whereRaw('1 = 0')->paginate(15)
                : Asset::where('organization_id', $this->orgId($request))
                    ->where(fn ($w) => $w->where('qr_code', $code)->orWhere('serial_number', $code))
                    ->with(['branch'])
                    ->paginate(15)
                    ->withQueryString();

            return view('assets.index', [
                'assets' => $assets,
                'branches' => collect(),
                'isEmployee' => true,
            ]);
        }

        $query = Asset::where('organization_id', $this->orgId($request))->with(['branch']);

        if ($q = trim((string) $request->input('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('serial_number', 'like', "%{$q}%")
                    ->orWhere('qr_code', 'like', "%{$q}%");
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }
        if ($branchId = $request->input('branch_id')) {
            $query->where('branch_id', $branchId);
        }

        $assets = $query->latest()->paginate(15)->withQueryString();

        $branches = Branch::where('organization_id', $this->orgId($request))->orderBy('name')->get();

        return view('assets.index', [
            'assets' => $assets,
            'branches' => $branches,
            'isEmployee' => false,
        ]);
    }

    public function create(Request $request)
    {
        $this->ensureManager($request);

        return view('assets.form', [
            'asset' => new Asset(),
            'branches' => $this->branches($request),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureManager($request);

        $data = $this->formData($request, null);
        $custody = $this->extractCustody($data);
        $data = $this->withoutCustody($data);
        $data['organization_id'] = $this->orgId($request);

        $asset = Asset::create($data);
        $asset->custodies()->create($custody + ['assigned_at' => now()]);

        return redirect()->route('assets.show', $asset)
            ->with('success', 'تم تسجيل الأصل وتوليد رمز QR ' . $asset->qr_code);
    }

    /** المسح من صفحة الأصول: يفتح بيانات الأصل مباشرة (الرابط أو الرمز أو الرقم التسلسلي) */
    public function lookup(Request $request)
    {
        $code = trim((string) $request->input('code'));
        $base = Asset::where('organization_id', $this->orgId($request));

        if (preg_match('#/assets/(\d+)#', $code, $m)) {
            $asset = (clone $base)->where('id', $m[1])->first();
        } else {
            $asset = (clone $base)
                ->where(fn ($w) => $w->where('qr_code', $code)->orWhere('serial_number', $code))
                ->first();
        }

        if (! $asset) {
            return redirect()->route('assets.index')->with('error', 'الرمز غير مسجل في النظام');
        }

        return redirect()->route('assets.show', $asset);
    }

    public function show(Request $request, Asset $asset)
    {
        $this->ensureSameOrg($request, $asset);
        $asset->load(['branch', 'currentCustodian']);

        $qrSvg = $this->qrSvg($asset);

        return view('assets.show', compact('asset', 'qrSvg'));
    }

    public function edit(Request $request, Asset $asset)
    {
        $this->ensureManager($request);
        $this->ensureSameOrg($request, $asset);

        return view('assets.form', [
            'asset' => $asset,
            'branches' => $this->branches($request),
        ]);
    }

    public function update(Request $request, Asset $asset)
    {
        $this->ensureManager($request);
        $this->ensureSameOrg($request, $asset);

        $data = $this->formData($request, $asset);
        $custody = $this->extractCustody($data);
        $data = $this->withoutCustody($data);

        $asset->fill($data);
        $asset->recalculateDepreciation();
        $asset->save();

        // تغيير المسؤول عن العهدة يُسجَّل كنقل جديد، والقديم يُقفل بتاريخ النقل
        $current = $asset->currentCustodian;
        $changed = ! $current
            || $current->name !== $custody['name']
            || $current->employee_number !== $custody['employee_number']
            || $current->phone !== $custody['phone'];

        if ($changed) {
            if ($current) {
                $current->update(['released_at' => now()]);
            }
            $asset->custodies()->create($custody + ['assigned_at' => now()]);
        }

        return redirect()->route('assets.show', $asset)->with('success', 'تم تعديل بيانات الأصل');
    }

    public function destroy(Request $request, Asset $asset)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $asset);

        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'تم حذف الأصل');
    }

    public function card(Request $request, Asset $asset)
    {
        $this->ensureManager($request);
        $this->ensureSameOrg($request, $asset);

        $asset->load(['branch', 'organization']);
        $qrSvg = $this->qrSvg($asset, 180);

        return view('assets.card', compact('asset', 'qrSvg'));
    }

    private function branches(Request $request)
    {
        return Branch::where('organization_id', $this->orgId($request))->orderBy('name')->get();
    }

    private function extractCustody(array $data): array
    {
        return [
            'name' => $data['custodian_name'],
            'employee_number' => $data['custodian_employee_number'],
            'phone' => $data['custodian_phone'],
        ];
    }

    private function withoutCustody(array $data): array
    {
        unset($data['custodian_name'], $data['custodian_employee_number'], $data['custodian_phone']);
        return $data;
    }

    /**
     * - مصدر التمويل يحدد الحقول: شراء ما فيه مانح ولا قيود، منحة لازم اسم المانح وشروطه، تبرع عيني لازم اسم المتبرع.
     * - أمين المخزن يختار الحالة (جديد أو قيد التشغيل) عند التسجيل، ويبدّلها بينهم لاحقاً إذا الأصل جديد أو قيد التشغيل.
     */
    private function formData(Request $request, ?Asset $asset): array
    {
        $orgId = $this->orgId($request);
        $isStorekeeper = $request->user()->role === User::ROLE_STOREKEEPER;
        $acq = (string) $request->input('acquisition_type');

        $serialRule = $asset
            ? Rule::unique('assets', 'serial_number')->ignore($asset->id)
            : Rule::unique('assets', 'serial_number');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(Asset::CATEGORIES))],
            'serial_number' => ['required', 'string', 'max:100', $serialRule],
            'acquisition_type' => ['required', Rule::in(array_keys(Asset::ACQUISITION_TYPES))],
            'acquisition_date' => ['required', 'date'],
            'cost' => ['required', 'numeric', 'min:0'],
            'useful_life_years' => ['required', 'integer', 'min:1', 'max:100'],
            'residual_value' => ['nullable', 'numeric', 'min:0'],
            'branch_id' => ['nullable', Rule::exists('branches', 'id')->where('organization_id', $orgId)],
            'warranty_end_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],

            'custodian_name' => ['required', 'string', 'max:255'],
            'custodian_employee_number' => ['required', 'string', 'max:50'],
            'custodian_phone' => ['required', 'string', 'max:50'],

            'donor_name' => ['nullable', 'string', 'max:255', Rule::requiredIf(in_array($acq, ['grant', 'in_kind_donation'], true))],
            'donor_conditions' => ['nullable', 'string', Rule::requiredIf($acq === 'grant')],
            'restriction_status' => ['nullable', Rule::in(['unrestricted', 'restricted'])],
            'restriction_type' => ['nullable', Rule::in(['temporary', 'permanent'])],
            'restriction_end_date' => ['nullable', 'date'],
            'restriction_notes' => ['nullable', 'string'],
        ];

        if ($isStorekeeper && $asset) {
            if (in_array($asset->status, ['new', 'in_use'], true)) {
                $rules['status'] = ['required', Rule::in(['new', 'in_use'])];
            }
        } elseif ($isStorekeeper) {
            $rules['status'] = ['required', Rule::in(['new', 'in_use'])];
        } else {
            $rules['status'] = ['required', Rule::in(array_keys(Asset::STATUSES))];
        }

        $data = $request->validate($rules, [
            'name.required' => 'اسم الأصل مطلوب',
            'serial_number.required' => 'الرقم التسلسلي مطلوب',
            'serial_number.unique' => 'هذا الرقم التسلسلي مسجل من قبل',
            'acquisition_date.required' => 'تاريخ الاقتناء مطلوب',
            'cost.required' => 'التكلفة مطلوبة',
            'useful_life_years.required' => 'العمر الافتراضي مطلوب',
            'custodian_name.required' => 'اسم المسؤول عن العهدة مطلوب',
            'custodian_employee_number.required' => 'الرقم الوظيفي للمسؤول مطلوب',
            'custodian_phone.required' => 'هاتف المسؤول مطلوب',
            'donor_name.required' => 'اسم المانح أو المتبرع مطلوب لهذا النوع من الاقتناء',
            'donor_conditions.required' => 'اكتب شروط المانح (الغرض والمدة)',
        ]);

        if ($acq === 'purchase') {
            // الشراء من موارد ذاتية: لا مانح ولا قيود
            $data['donor_name'] = null;
            $data['donor_conditions'] = null;
            $data['restriction_status'] = 'unrestricted';
            $data['restriction_type'] = null;
            $data['restriction_end_date'] = null;
            $data['restriction_notes'] = null;
        } else {
            $data['restriction_status'] = $data['restriction_status']
                ?? ($acq === 'grant' ? 'restricted' : 'unrestricted');

            if ($data['restriction_status'] === 'unrestricted') {
                $data['restriction_type'] = null;
                $data['restriction_end_date'] = null;
            }
        }

        $data['residual_value'] = $data['residual_value'] ?? 0;

        return $data;
    }
}
