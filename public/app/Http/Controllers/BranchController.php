<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->isAdmin(), 403, 'هذه الصفحة للمدير فقط');
    }

    private function ensureSameOrg(Request $request, Branch $branch): void
    {
        abort_unless($branch->organization_id === $request->user()->organization_id, 404);
    }

    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $branches = Branch::where('organization_id', $request->user()->organization_id)
            ->withCount(['users', 'assets'])
            ->orderBy('name')
            ->get();

        return view('branches.index', compact('branches'));
    }

    public function create(Request $request)
    {
        $this->ensureAdmin($request);
        return view('branches.form', ['branch' => new Branch()]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin($request);

        $data = $this->validated($request);
        $data['organization_id'] = $request->user()->organization_id;
        Branch::create($data);

        return redirect()->route('branches.index')->with('success', 'تمت إضافة الفرع بنجاح');
    }

    public function edit(Request $request, Branch $branch)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $branch);

        return view('branches.form', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $branch);

        $branch->update($this->validated($request));

        return redirect()->route('branches.index')->with('success', 'تم تعديل الفرع');
    }

    public function destroy(Request $request, Branch $branch)
    {
        $this->ensureAdmin($request);
        $this->ensureSameOrg($request, $branch);

        if ($branch->assets()->exists()) {
            return back()->with('error', 'لا يمكن حذف الفرع لأن به أصولاً مسجلة');
        }

        $branch->delete();

        return redirect()->route('branches.index')->with('success', 'تم حذف الفرع');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'manager_name' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'اسم الفرع مطلوب',
        ]);
    }
}
