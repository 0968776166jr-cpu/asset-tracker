<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->isAdmin(), 403, 'هذه الصفحة للمدير فقط');
    }

    private function ensureSameOrg(Request $request, User $user): void
    {
        abort_unless($user->organization_id === $request->user()->organization_id, 404);
    }

    private function branches(Request $request)
    {
        return Branch::where('organization_id', $request->user()->organization_id)
            ->orderBy('name')
            ->get();
    }

    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $users = User::where('organization_id', $request->user()->organization_id)
            ->with('branch')
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users'));
    }

    public function create(Request $request)
    {
        $this->ensureAdmin($request);

        return view('users.form', [
            'user' => new User(),
            'branches' => $this->branches($request),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin($request);

        $data = $this->validated($request, null);
        $data['organization_id'] = $request->user()->organization_id;
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('users.index')->with('success', 'تمت إضافة المستخدم بنجاح');
    }

    public function edit(Request $request, User $user)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $user);

        return view('users.form', [
            'user' => $user,
            'branches' => $this->branches($request),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $user);

        $data = $this->validated($request, $user);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'تم تعديل بيانات المستخدم');
    }

    public function destroy(Request $request, User $user)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $user);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'لا يمكنك حذف حسابك الحالي');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'تم حذف المستخدم');
    }

    private function validated(Request $request, ?User $user): array
    {
        $orgId = $request->user()->organization_id;

        $emailRule = $user
            ? Rule::unique('users', 'email')->ignore($user->id)
            : Rule::unique('users', 'email');

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'employee_number' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', $emailRule],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'branch_id' => ['nullable', Rule::exists('branches', 'id')->where('organization_id', $orgId)],
            'password' => $user
                ? ['nullable', 'string', 'min:8']
                : ['required', 'string', 'min:8'],
        ], [
            'name.required' => 'الاسم مطلوب',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'هذا البريد مسجل من قبل',
            'role.required' => 'الدور مطلوب',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور لا تقل عن 8 أحرف',
        ]);
    }
}
