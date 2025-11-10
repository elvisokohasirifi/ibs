<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Traits\HasUuid;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, CrudTrait, HasUuid;

    protected $fillable = ['name', 'student_id_number', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['email_verified_at' => 'datetime'];

    public function setPasswordAttribute($value)
    {
        // 1. Only do anything if the value is not empty
        if (empty($value)) {
            return;
        }

        // 2. Check if the value is already a 60-character Bcrypt hash
        if (strlen($value) === 60 && strpos($value, '$2y$') === 0) {
            // It's already hashed, so just set it
            $this->attributes['password'] = $value;
        } else {
            // It's plain text, so hash it
            $this->attributes['password'] = Hash::make($value);
        }
    }

    public function grades() { return $this->hasMany(Grade::class); }
    public function isSuperAdmin() { return $this->role === 'superadmin'; }
    public function isAdmin() { return $this->role === 'admin'; }
    public function isStudent() { return $this->role === 'student'; }
}
