<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">corporate_fare</span>
                </div>
                <span class="text-lg font-extrabold text-slate-900 tracking-tight">
                    Construct<span class="text-amber-600">Pro</span>
                </span>
            </a>

            <!-- Nav Links (Desktop) -->
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}#fitur" class="text-sm font-medium text-slate-600 hover:text-slate-900">Fitur</a>
                <a href="{{ route('home') }}#tentang" class="text-sm font-medium text-slate-600 hover:text-slate-900">Tentang</a>
                <a href="{{ route('home') }}#kontak" class="text-sm font-medium text-slate-600 hover:text-slate-900">Kontak</a>
            </div>

            <!-- CTA Buttons -->
            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900 px-4 py-2">
                    Masuk
                </a>
                <a href="{{ route('register.company') }}" class="text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 px-4 py-2 rounded-xl shadow transition">
                    Daftar Perusahaan
                </a>
            </div>

            <!-- Mobile Toggle -->
            <button @click="open = !open" class="md:hidden p-2 text-slate-600">
                <span class="material-symbols-outlined" x-text="open ? 'close' : 'menu'"></span>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-cloak class="md:hidden pb-4 space-y-2">
            <a href="{{ route('home') }}#fitur" class="block px-2 py-2 text-sm font-medium text-slate-600">Fitur</a>
            <a href="{{ route('home') }}#tentang" class="block px-2 py-2 text-sm font-medium text-slate-600">Tentang</a>
            <a href="{{ route('login') }}" class="block px-2 py-2 text-sm font-semibold text-slate-900">Masuk</a>
            <a href="{{ route('register.company') }}" class="block px-2 py-2 text-sm font-semibold text-white bg-slate-900 rounded-xl text-center">
                Daftar Perusahaan
            </a>
        </div>
    </div>
</nav>
