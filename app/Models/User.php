<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Company;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'company_id',
        'name',
        'username',
        'email',
        'phone_number',
        'password',
        'failed_login_attempts',
        'locked_until',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

   protected $casts = [
        'email_verified_at' => 'datetime',
        'locked_until' => 'datetime',
        'is_active' => 'boolean',
        'failed_login_attempts' => 'integer',
    ];

    /**
     * Relasi ke Company (Null jika SuperAdmin/Internal Platform)
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Helper apakah user sedang dalam masa penguncian (Lockout)
     */
    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }


}
