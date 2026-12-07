<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_STOREKEEPER = 'storekeeper';
    public const ROLE_EMPLOYEE = 'employee';

    public const ROLES = [
        'admin' => 'مدير المنظمة',
        'storekeeper' => 'أمين المخزن',
        'employee' => 'موظف / متطوع',
    ];

    protected $fillable = [
        'organization_id', 'branch_id', 'name', 'employee_number',
        'email', 'phone', 'password', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function organization() { return $this->belongsTo(Organization::class); }
    public function branch()       { return $this->belongsTo(Branch::class); }
    public function assets()       { return $this->hasMany(Asset::class); }

    public function isAdmin(): bool       { return $this->role === self::ROLE_ADMIN; }
    public function isStorekeeper(): bool { return $this->role === self::ROLE_STOREKEEPER; }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }
}
