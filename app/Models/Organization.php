<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = ['name', 'type', 'email', 'phone', 'address', 'logo'];

    public function branches() { return $this->hasMany(Branch::class); }
    public function users()    { return $this->hasMany(User::class); }
    public function assets()   { return $this->hasMany(Asset::class); }
}
