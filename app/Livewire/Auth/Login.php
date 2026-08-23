<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Login extends Component
{
    public string $login = ''; // Bisa diisi Username, Email, atau Phone Number
    public string $password = '';
    public bool $remember = false;

    protected $rules = [
        'login' => 'required|string',
        'password' => 'required|string',
    ];

    public function authenticate()
    {
        $this->validate();

        // Cari user berdasarkan Email, Username, atau Phone Number
        $user = User::where('email', $this->login)
            ->orWhere('username', $this->login)
            ->orWhere('phone_number', $this->login)
            ->first();

        // 1. Validasi Jika User Tidak Ditemukan
        if (!$user) {
            $this->addError('login', 'Akun tidak ditemukan atau kredensial salah.');
            return;
        }

        // 2. Cek Akun Aktif/Non-Aktif
        if (!$user->is_active) {
            $this->addError('login', 'Akun Anda dinonaktifkan. Silakan hubungi administrator.');
            return;
        }

        // 3. Cek Status Lockout (Gagal 3x, tunggu 5 menit)
        if ($user->isLocked()) {
            $minutesLeft = now()->diffInMinutes($user->locked_until) + 1;
            $this->addError('login', "Akun terblokir sementara karena 3x gagal login. Coba lagi dalam {$minutesLeft} menit.");
            return;
        }

        // 4. Verifikasi Password
        if (!Hash::check($this->password, $user->password)) {
            $user->increment('failed_login_attempts');

            // Jika percobaan gagal sudah mencapai 3 kali
            if ($user->failed_login_attempts >= 3) {
                $user->update([
                    'locked_until' => now()->addMinutes(5),
                    'failed_login_attempts' => 0 // Reset hitungan agar hitung baru setelah 5 menit
                ]);

                $this->addError('login', 'Anda telah salah memasukkan password 3 kali. Akun terkunci selama 5 menit.');
            } else {
                $remaining = 3 - $user->failed_login_attempts;
                $this->addError('login', "Password salah! Kesempatan tersisa: {$remaining} kali lagi.");
            }

            return;
        }

        // 5. Login Berhasil - Reset Kunci & Attempt
        $user->update([
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);

        Auth::login($user, $this->remember);
        session()->regenerate();

        // Redireksi berdasarkan Role/Akses User
        if ($user->hasAnyRole(['SuperAdmin', 'Administrator', 'Moderator'])) {
            return redirect()->intended('/admin/dashboard');
        }

        return redirect()->intended('/dashboard');
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.guest');
    }
}
