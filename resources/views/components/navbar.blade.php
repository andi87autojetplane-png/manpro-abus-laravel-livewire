<nav x-data="{
        openProfile: false,
        isFixed: localStorage.getItem('nav_fixed') !== 'false'
    }"
    x-init="$watch('isFixed', val => localStorage.setItem('nav_fixed', val))"
    :class="isFixed ? 'sticky top-0 z-40 shadow-sm' : 'relative z-40'"
    class="bg-white border-b border-slate-200 transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- SISI KIRI: Logo & Menu Utama -->
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold shadow-sm">
                        <span class="material-symbols-outlined text-xl">corporate_fare</span>
                    </div>
                    <span class="font-extrabold text-lg text-slate-900 tracking-tight">Construct<span class="text-amber-600">Pro</span></span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }} flex items-center gap-2 transition">
                        <span class="material-symbols-outlined text-base">dashboard</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="px-3.5 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center gap-2 transition">
                        <span class="material-symbols-outlined text-base">apartment</span>
                        <span>Proyek</span>
                    </a>
                    <a href="#" class="px-3.5 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center gap-2 transition">
                        <span class="material-symbols-outlined text-base">request_quote</span>
                        <span>Pengadaan</span>
                    </a>
                    <a href="#" class="px-3.5 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center gap-2 transition">
                        <span class="material-symbols-outlined text-base">local_shipping</span>
                        <span>Vendor</span>
                    </a>
                </div>
            </div>

            <!-- SISI KANAN: Notifikasi & Dropdown User -->
            <div class="flex items-center gap-3">
                <button type="button" class="relative p-2 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition">
                    <span class="material-symbols-outlined text-xl">notifications</span>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
                </button>

                <div class="h-6 w-px bg-slate-200"></div>

                <!-- Dropdown Profil User -->
                <div class="relative" @click.away="openProfile = false">
                    <button @click="openProfile = !openProfile" class="flex items-center gap-2.5 p-1.5 rounded-xl hover:bg-slate-100 transition border border-transparent hover:border-slate-200">
                        <div class="w-8 h-8 rounded-lg bg-slate-900 text-white text-xs font-bold flex items-center justify-center shadow-sm">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'Admin', 0, 2)) }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-xs font-bold text-slate-800 leading-none">
                                {{ auth()->user()?->name ?? 'Administrator' }}
                            </p>
                            <p class="text-[10px] font-medium text-slate-500 mt-1 leading-none">
                                {{ auth()->user()?->roles?->first()?->name ?? 'Company Admin' }}
                            </p>
                        </div>
                        <span class="material-symbols-outlined text-slate-400 text-lg transition-transform duration-200" :class="{ 'rotate-180': openProfile }">expand_more</span>
                    </button>

                    <!-- Panel Dropdown Menu -->
                    <div x-show="openProfile"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-64 rounded-2xl bg-white shadow-xl border border-slate-200 py-2 text-slate-700 z-50 divide-y divide-slate-100"
                         style="display: none;">

                        <!-- Header Profil -->
                        <div class="px-4 py-3 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-900 text-white text-sm font-bold flex items-center justify-center shadow-sm shrink-0">
                                {{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 2)) }}
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ auth()->user()->email ?? 'admin@company.com' }}</p>
                            </div>
                        </div>

                        <!-- Menu Utilitas -->
                        <div class="py-1.5">
                            <a href="#" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium hover:bg-slate-50 text-slate-700 transition">
                                <span class="material-symbols-outlined text-slate-400 text-base">corporate_fare</span>
                                Profil Perusahaan
                            </a>
                            <a href="#" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium hover:bg-slate-50 text-slate-700 transition">
                                <span class="material-symbols-outlined text-slate-400 text-base">person</span>
                                Pengaturan Akun
                            </a>
                        </div>

                        <!-- Toggle Navbar Position -->
                        <div class="px-4 py-2.5 bg-slate-50/60">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs font-medium text-slate-700">
                                    <span class="material-symbols-outlined text-slate-400 text-base" x-text="isFixed ? 'push_pin' : 'keep_off'"></span>
                                    <span>Header Fixed</span>
                                </div>

                                <!-- Toggle Switch Widget -->
                                <button type="button"
                                        @click="isFixed = !isFixed"
                                        class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                        :class="isFixed ? 'bg-slate-900' : 'bg-slate-300'">
                                    <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                          :class="isFixed ? 'translate-x-4' : 'translate-x-0'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Tombol Logout -->
                        <div class="pt-1.5">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 text-left transition">
                                    <span class="material-symbols-outlined text-base">logout</span>
                                    Keluar Aplikasi
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</nav>
