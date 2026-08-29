<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

#[Layout('layouts.guest')]
class Login extends Component
{
    public string $login = '';
    public string $password = '';
    public bool $remember = false;

    protected $rules = [
        'login' => 'required|string',
        'password' => 'required|string',
    ];

    public function authenticate()
    {
        try {
            $this->validate();

            $user = User::where(function ($query) {
                $query->where('email', $this->login)
                    ->orWhere('username', $this->login)
                    ->orWhere('phone_number', $this->login);
            })->first();

            if (!$user) {
                $this->dispatch('notify', type: 'error', message: 'Akun tidak ditemukan atau kredensial salah.');
                $this->addError('login', 'Akun tidak ditemukan atau kredensial salah.');
                return;
            }

            if (!$user->is_active) {
                $this->dispatch('notify', type: 'error', message: 'Akun Anda dinonaktifkan. Silakan hubungi administrator.');
                $this->addError('login', 'Akun Anda dinonaktifkan.');
                return;
            }

            if ($user->isLocked()) {
                if ($user->password_reset_required) {
                    $waktu = $user->locked_until->translatedFormat('d M Y, H:i');
                    $msg = "Akun terkunci karena 9x gagal login. Coba lagi setelah {$waktu}, atau reset password.";
                } else {
                    $minutesLeft = now()->diffInMinutes($user->locked_until) + 1;
                    $msg = "Akun terblokir sementara. Coba lagi dalam {$minutesLeft} menit.";
                }
                $this->dispatch('notify', type: 'warning', message: $msg);
                $this->addError('login', $msg);
                return;
            }

            if ($user->password_reset_required) {
                $msg = 'Demi keamanan, Anda wajib mereset password sebelum bisa login kembali.';
                $this->dispatch('notify', type: 'warning', message: $msg);
                $this->addError('login', $msg);
                return;
            }

            if (!Hash::check($this->password, $user->password)) {
                $user->registerFailedAttempt();
                $user->refresh();

                if ($user->password_reset_required) {
                    $msg = 'Anda telah 9 kali salah password. Akun dikunci 1x24 jam.';
                } elseif ($user->locked_until) {
                    $msg = 'Anda telah salah memasukkan password 3 kali. Akun terkunci 5 menit.';
                } else {
                    $remaining = 3 - $user->failed_login_attempts;
                    $msg = "Password salah! Kesempatan tersisa: {$remaining} kali lagi.";
                }
                $this->dispatch('notify', type: 'error', message: $msg);
                $this->addError('login', $msg);
                return;
            }

            // Login berhasil
            $user->clearLockout();
            Auth::login($user, $this->remember);
            session()->regenerate();

            $this->dispatch('notify', type: 'success', message: 'Login berhasil! Mengalihkan ke dashboard...', duration: 1500);

            if ($user->company_id && $user->company && $user->company->status !== 'approved') {
                return redirect()->route('company.pending');
            }

            if ($user->hasAnyRole(['super-admin', 'system-support', 'system-auditor'])) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('dashboard'));

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // biarkan validasi form berjalan normal
        } catch (\Throwable $e) {
            Log::error('Login error: ' . $e->getMessage(), ['exception' => $e]);
            $this->dispatch('notify', type: 'error', message: 'Terjadi kesalahan sistem. Silakan coba lagi atau hubungi administrator.');
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}