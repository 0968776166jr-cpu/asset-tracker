<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetStatusRequest extends Model
{
    public const TARGETS = [
        'damaged' => 'تالف',
        'disposed' => 'تم التخلص منه',
    ];

    public const STATUSES = [
        'pending' => 'بانتظار الموافقة',
        'approved' => 'موافق عليه',
        'rejected' => 'مرفوض',
    ];

    protected $fillable = [
        'asset_id', 'requested_by', 'target_status', 'reason', 'status', 'decided_by', 'decided_at',
    ];

    protected $casts = ['decided_at' => 'datetime'];

    public function asset()     { return $this->belongsTo(Asset::class); }
    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
    public function decider()   { return $this->belongsTo(User::class, 'decided_by'); }
}
