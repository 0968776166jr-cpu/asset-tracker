<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryCount extends Model
{
    public const STATUSES = [
        'draft' => 'جرد مفتوح',
        'submitted' => 'بانتظار الاعتماد',
        'approved' => 'معتمد',
    ];

    protected $fillable = [
        'organization_id', 'branch_id', 'count_date', 'created_by', 'status', 'notes',
    ];

    protected $casts = ['count_date' => 'date'];

    public function branch()  { return $this->belongsTo(Branch::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function items()   { return $this->hasMany(InventoryCountItem::class); }
}
