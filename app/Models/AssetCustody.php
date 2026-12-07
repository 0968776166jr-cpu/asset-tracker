<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetCustody extends Model
{
    protected $fillable = ['asset_id', 'name', 'employee_number', 'phone', 'assigned_at', 'released_at'];

    protected $casts = [
        'assigned_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function asset() { return $this->belongsTo(Asset::class); }
}
