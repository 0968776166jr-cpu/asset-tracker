<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryCountItem extends Model
{
    protected $fillable = ['inventory_count_id', 'asset_id', 'found', 'notes'];

    protected $casts = ['found' => 'boolean'];

    public function inventoryCount() { return $this->belongsTo(InventoryCount::class); }
    public function asset()          { return $this->belongsTo(Asset::class); }
}
