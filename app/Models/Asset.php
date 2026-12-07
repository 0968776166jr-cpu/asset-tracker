<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'new' => 'جديد',
        'in_use' => 'قيد التشغيل',
        'under_maintenance' => 'تحت الصيانة',
        'damaged' => 'تالف',
        'disposed' => 'تم التخلص منه',
    ];

    public const CATEGORIES = [
        'vehicles' => 'مركبات',
        'electronics' => 'أجهزة إلكترونية',
        'furniture' => 'أثاث',
        'medical' => 'أجهزة طبية',
    ];

    public const ACQUISITION_TYPES = [
        'purchase' => 'شراء',
        'in_kind_donation' => 'تبرع عيني',
        'grant' => 'منحة',
    ];

    protected $fillable = [
        'organization_id', 'branch_id', 'user_id', 'responsible_name', 'name', 'category',
        'serial_number', 'qr_code', 'acquisition_type', 'acquisition_date',
        'cost', 'useful_life_years', 'residual_value', 'depreciation_method',
        'accumulated_depreciation', 'book_value',
        'donor_name', 'donor_conditions', 'restriction_status', 'restriction_type',
        'restriction_end_date', 'restriction_notes',
        'warranty_end_date', 'status', 'description', 'image',
    ];

    protected $casts = [
        'acquisition_date' => 'date',
        'warranty_end_date' => 'date',
        'restriction_end_date' => 'date',
        'cost' => 'decimal:2',
        'residual_value' => 'decimal:2',
        'accumulated_depreciation' => 'decimal:2',
        'book_value' => 'decimal:2',
    ];

    public function organization() { return $this->belongsTo(Organization::class); }
    public function branch()       { return $this->belongsTo(Branch::class); }
    public function user()         { return $this->belongsTo(User::class); }
    public function maintenances() { return $this->hasMany(Maintenance::class); }

    /** سجل العهدة كاملاً، والمسؤول الحالي هو آخر سجل غير مُقفل */
    public function custodies()
    {
        return $this->hasMany(AssetCustody::class)->latest('assigned_at');
    }

    public function currentCustodian()
    {
        return $this->hasOne(AssetCustody::class)
            ->whereNull('released_at')
            ->latestOfMany('assigned_at');
    }

    /** الإهلاك السنوي = (التكلفة - القيمة التخريدية) ÷ العمر الافتراضي */
    public function annualDepreciation(): float
    {
        if ($this->useful_life_years < 1) {
            return 0;
        }
        return ((float) $this->cost - (float) $this->residual_value) / $this->useful_life_years;
    }

    /** يحدّث مجمع الإهلاك والقيمة الدفترية (القسط الثابت) */
    public function recalculateDepreciation(?Carbon $asOf = null): void
    {
        // الأصل المتخلص منه يتوقف إهلاكه
        if ($this->status === 'disposed') {
            return;
        }

        $asOf = $asOf ?? now();
        $years = max(0, $this->acquisition_date->diffInYears($asOf));
        $depreciable = (float) $this->cost - (float) $this->residual_value;

        $accumulated = min($this->annualDepreciation() * $years, $depreciable);

        $this->accumulated_depreciation = round($accumulated, 2);
        $this->book_value = round((float) $this->cost - $accumulated, 2);
    }

    /** يولّد رمز QR نصياً مرتبطاً برقم الأصل، مثل AST-0001 */
    public function generateQrCode(): void
    {
        $this->qr_code = 'AST-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    protected static function booted(): void
    {
        static::creating(function (Asset $asset) {
            $asset->recalculateDepreciation();
        });

        static::created(function (Asset $asset) {
            if (! $asset->qr_code) {
                $asset->generateQrCode();
                $asset->saveQuietly();
            }
        });
    }
}
