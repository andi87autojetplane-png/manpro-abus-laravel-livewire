<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class ForgotPassword extends Component
{
    public string $email = '';
    public ?string $status = null;

    protected $rules = ['email' => 'required|email'];

    public function sendResetLink()
    {
        $this->validate();
        $this->status = null;

        $user = User::where('email', $this->email)->first();

        if ($user && $user->password_reset_required && $user->locked_until?->isFuture()) {
            $waktu = $user->locked_until->translatedFormat('d M Y, H:i');
            $this->addError('email', "Anda masih dalam masa tunggu. Reset password baru bisa dilakukan setelah {$waktu}.");
            return;
        }

        $result = Password::sendResetLink(['email' => $this->email]);

        // Pesan digeneralisir agar tidak membocorkan email terdaftar/tidak
        $this->status = 'Jika email terdaftar, link reset password telah dikirim.';
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
