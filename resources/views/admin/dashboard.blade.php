<x-app-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-8">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Dashboard Admin</h1>
                <p class="text-sm text-slate-500 mt-1">Panel internal platform ConstructPro.</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <a href="{{ route('admin.companies') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-2xl">domain_verification</span>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Approval Perusahaan</h3>
                    <p class="text-xs text-slate-500 mt-1">Tinjau pendaftaran perusahaan baru</p>
                </div>
            </a>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-2xl">groups</span>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Total User</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ \App\Models\User::count() }} akun terdaftar</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-2xl">apartment</span>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Total Perusahaan</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ \App\Models\Company::count() }} terdaftar</p>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>