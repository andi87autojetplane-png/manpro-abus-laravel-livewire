<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Company;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'company_id', 'name', 'username', 'email', 'phone_number',
        'password', 'failed_login_attempts', 'locked_until', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'locked_until' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'failed_login_attempts' => 'integer',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    public function needsPasswordReset(): bool
    {
        return $this->password_reset_required === true;
    }

    /**
     * Catat 1x percobaan login gagal, dan eskalasi lockout jika perlu.
     * 3x gagal -> kunci 5 menit.
     * 3x siklus kunci 5 menit (9x gagal total) -> kunci 1 hari + wajib reset password.
     */
    public function registerFailedAttempt(): void
    {
        $this->increment('failed_login_attempts');
        $this->refresh();

        if ($this->failed_login_attempts >= 3) {
            $this->lockout_cycles++;

            if ($this->lockout_cycles >= 3) {
                $this->locked_until = now()->addDay();
                $this->password_reset_required = true;
            } else {
                $this->locked_until = now()->addMinutes(5);
            }

            $this->failed_login_attempts = 0;
            $this->save();
        }
    }

    public function clearLockout(): void
    {
        $this->update([
            'failed_login_attempts' => 0,
            'lockout_cycles' => 0,
            'locked_until' => null,
            'password_reset_required' => false,
        ]);
    }

    }
