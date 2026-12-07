<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    /** الموظف يطلب ويدخل التكلفة ← المدير يعتمد (الأصل يصير تحت الصيانة) ← الموظف يستلم (الأصل قيد التشغيل) */
    public const STATUSES = [
        'requested' => 'بانتظار اعتماد المدير',
        'approved' => 'تحت الصيانة',
        'received' => 'تم الاستلام',
    ];

    public const FAULT_TYPES = [
        'عطل كهربائي',
        'عطل ميكانيكي',
        'تلف في الشاشة',
        'مشكلة برمجية',
        'أخرى',
    ];

    protected $fillable = [
        'asset_id', 'requested_by', 'fault_type', 'description',
        'cost', 'invoice_number', 'maintenance_date', 'status',
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'cost' => 'decimal:2',
    ];

    public function asset()     { return $this->belongsTo(Asset::class); }
    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
}
