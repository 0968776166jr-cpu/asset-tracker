<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryException extends Model
{
    public const KINDS = [
        'no_label' => 'موجود بدون ملصق QR (أعد طباعة الملصق)',
        'other_branch' => 'مسجل في فرع آخر (طلب نقل)',
        'unregistered' => 'غير مسجل في النظام (يحتاج تسجيل بالمستند)',
    ];

    public const STATUSES = [
        'open' => 'مفتوح',
        'resolved' => 'تمت المعالجة',
    ];

    protected $fillable = [
        'inventory_count_id', 'asset_id', 'serial_number', 'kind',
        'description', 'status', 'resolution_note', 'reported_by',
    ];

    public function asset()    { return $this->belongsTo(Asset::class); }
    public function reporter() { return $this->belongsTo(User::class, 'reported_by'); }
}
