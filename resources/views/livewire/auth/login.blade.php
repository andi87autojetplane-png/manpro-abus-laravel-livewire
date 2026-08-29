<div class="min-h-screen bg-slate-50 flex flex-col justify-center items-center p-4">

    <!-- Card Container -->
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl p-8 space-y-6">

        <!-- Branding Header -->
        <div class="text-center space-y-2">
            <div
                class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-slate-900 text-white shadow-md mb-2">
                <span class="material-symbols-outlined text-2xl">corporate_fare</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                Construct<span class="text-amber-600">Pro</span>
            </h1>
            <p class="text-xs text-slate-500 font-medium">Masuk menggunakan Username, Email, atau No. HP</p>
        </div>

        <!-- Form -->
        <!-- Ubah tag <form> menjadi seperti ini -->
        <form wire:submit.prevent="authenticate" class="space-y-4" x-data="{ showPassword: false }">
    {{-- @csrf dihapus, Livewire handle CSRF otomatis lewat AJAX header --}}

            <!-- Input Login -->
            <div>
                <label for="login"
                    class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Username / Email / No. HP
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <span class="material-symbols-outlined text-lg">person</span>
                    </div>
                    <!-- Tambahkan wire:model="login" di sini -->
                    <input id="login" type="text" wire:model="login" required autofocus
                        placeholder="nama@perusahaan.com / username / 0812..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition @error('login') border-red-500 @enderror">
                </div>
                @error('login')
                    <p class="text-xs text-red-600 mt-1.5 font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <!-- Input Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">
                        Password
                    </label>
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <span class="material-symbols-outlined text-lg">lock</span>
                    </div>
                    <!-- Tambahkan wire:model="password" di sini -->
                    <input id="password" :type="showPassword ? 'text' : 'password'" wire:model="password" required
                        placeholder="••••••••"
                        class="w-full pl-10 pr-10 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition">

                    <div class="text-right mt-1.5">
                        <a href="{{ route('password.request') }}"
                            class="text-xs font-semibold text-slate-600 hover:text-slate-900">Lupa password?</a>
                    </div>
                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                        <span class="material-symbols-outlined text-lg"
                            x-text="showPassword ? 'visibility_off' : 'visibility'"></span>
                    </button>
                </div>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <!-- Tambahkan wire:model="remember" di sini -->
                    <input type="checkbox" wire:model="remember"
                        class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                    <span class="text-xs text-slate-600 font-medium">Ingat saya</span>
                </label>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" 
                wire:loading.attr="disabled"
                wire:target="authenticate"
                class="w-full py-3 px-4 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                <span wire:loading.remove wire:target="authenticate">Masuk ke Akun</span>
                <span wire:loading wire:target="authenticate">Memproses...</span>
                <span wire:loading.remove wire:target="authenticate" class="material-symbols-outlined text-lg">arrow_forward</span>
                <svg wire:loading wire:target="authenticate" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            </button>
        </form>

        <!-- Footer Card -->
        <div class="text-center pt-2 border-t border-slate-100">
            <p class="text-xs text-slate-500">
                Belum punya akun?
                <a href="{{ route('register.company') }}" class="font-bold text-slate-900 hover:underline">Daftar
                    Perusahaan</a>
            </p>
        </div>
    </div>

</div>
