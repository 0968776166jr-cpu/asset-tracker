<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = ['organization_id', 'name', 'city', 'address', 'phone', 'manager_name'];

    public function organization() { return $this->belongsTo(Organization::class); }
    public function users()        { return $this->hasMany(User::class); }
    public function assets()       { return $this->hasMany(Asset::class); }
}
