<?php

namespace App\Support;

use App\Models\AssetStatusRequest;
use App\Models\InventoryCount;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * الإشعارات الحمراء: عدد الحركات الجديدة لكل قسم حسب دور المستخدم.
 * تختفي عند فتح القسم، وتظهر من جديد مع أي حركة بعد آخر فتح.
 */
class Badges
{
    private const EPOCH = '1970-01-01 00:00:00';

    public static function markSeen(User $user, string $section): void
    {
        DB::table('section_views')->updateOrInsert(
            ['user_id' => $user->id, 'section' => $section],
            ['seen_at' => now()]
        );
    }

    private static function since(User $user, string $section): string
    {
        return DB::table('section_views')
            ->where('user_id', $user->id)
            ->where('section', $section)
            ->value('seen_at') ?? self::EPOCH;
    }

    public static function counts(User $user): array
    {
        $orgId = $user->organization_id;
        $role = $user->role;
        $out = ['maintenance' => 0, 'asset-status' => 0, 'inventory' => 0];

        // الصيانة: المدير يشوف الطلبات الجديدة، والموظف يشوف طلباته اللي اتوافق عليها
        $maint = Maintenance::whereHas('asset', fn ($q) => $q->where('organization_id', $orgId));
        if ($role === User::ROLE_ADMIN) {
            $out['maintenance'] = (clone $maint)->where('status', 'requested')
                ->where('created_at', '>', self::since($user, 'maintenance'))->count();
        } elseif ($role === User::ROLE_EMPLOYEE) {
            $out['maintenance'] = (clone $maint)->where('requested_by', $user->id)
                ->where('status', 'approved')
                ->where('updated_at', '>', self::since($user, 'maintenance'))->count();
        }

        // طلبات تغيير الحالة: المدير يشوف الطلبات المعلّقة، والموظف يشوف القرارات
        $status = AssetStatusRequest::whereHas('asset', fn ($q) => $q->where('organization_id', $orgId));
        if ($role === User::ROLE_ADMIN) {
            $out['asset-status'] = (clone $status)->where('status', 'pending')
                ->where('created_at', '>', self::since($user, 'asset-status'))->count();
        } elseif ($role === User::ROLE_EMPLOYEE) {
            $out['asset-status'] = (clone $status)->where('requested_by', $user->id)
                ->whereIn('status', ['approved', 'rejected'])
                ->where('decided_at', '>', self::since($user, 'asset-status'))->count();
        }

        // الجرد: الموظف يشوف الجرد الجديد المفتوح، والمدير يشوف الجرد المرسل، وأمين المخزن يشوف النتيجة المعتمدة
        $inv = InventoryCount::where('organization_id', $orgId);
        if ($role === User::ROLE_ADMIN) {
            $out['inventory'] = (clone $inv)->where('status', 'submitted')
                ->where('updated_at', '>', self::since($user, 'inventory'))->count();
        } elseif ($role === User::ROLE_EMPLOYEE) {
            $out['inventory'] = (clone $inv)->where('status', 'draft')
                ->where('created_at', '>', self::since($user, 'inventory'))->count();
        } elseif ($role === User::ROLE_STOREKEEPER) {
            $out['inventory'] = (clone $inv)->where('status', 'approved')->where('branch_id', $user->branch_id)
                ->where('updated_at', '>', self::since($user, 'inventory'))->count();
        }

        return $out;
    }
}
