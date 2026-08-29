{{-- resources/views/livewire/auth/reset-password.blade.php --}}
<div class="min-h-screen bg-slate-50 flex flex-col justify-center items-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl p-8 space-y-6">
        <h1 class="text-xl font-bold text-slate-900 text-center">Reset Password</h1>

        <form wire:submit="resetPassword" class="space-y-4">
            <div>
                <input type="email" wire:model="email" placeholder="Email"
                    class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                @error('email') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <div>
                <input type="password" wire:model="password" placeholder="Password baru"
                    class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                @error('password') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <div>
                <input type="password" wire:model="password_confirmation" placeholder="Konfirmasi password baru"
                    class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm rounded-xl">
                Reset Password
            </button>
        </form>
    </div>
</div>