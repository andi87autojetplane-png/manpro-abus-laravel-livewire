{{-- resources/views/livewire/auth/forgot-password.blade.php --}}
<div class="min-h-screen bg-slate-50 flex flex-col justify-center items-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl p-8 space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-xl font-bold text-slate-900">Lupa Password</h1>
            <p class="text-xs text-slate-500">Masukkan email untuk menerima link reset password</p>
        </div>

        @if ($status)
            <div class="text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl p-3">{{ $status }}</div>
        @endif

        <form wire:submit="sendResetLink" class="space-y-4">
            <div>
                <input type="email" wire:model="email" placeholder="Email terdaftar"
                    class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900">
                @error('email') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm rounded-xl">
                Kirim Link Reset
            </button>
        </form>

        <div class="text-center pt-2 border-t border-slate-100">
            <a href="{{ route('login') }}" class="text-xs font-bold text-slate-900 hover:underline">Kembali ke Login</a>
        </div>
    </div>
</div>