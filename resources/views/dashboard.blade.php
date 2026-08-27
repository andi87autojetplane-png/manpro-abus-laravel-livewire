<x-app-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-8">

        <!-- Header & Welcome -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Dashboard Utama</h1>
                <p class="text-sm text-slate-500 mt-1">Selamat datang kembali! Berikut ringkasan aktivitas proyek & pengadaan Anda.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="#" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-medium text-sm rounded-xl shadow transition inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">add_circle</span>
                    <span>Proyek Baru</span>
                </a>
            </div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Stat 1 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Proyek</p>
                    <h3 class="text-3xl font-bold text-slate-900 mt-1">12</h3>
                    <span class="text-xs text-emerald-600 font-medium inline-flex items-center gap-1 mt-2">
                        <span class="material-symbols-outlined text-sm">trending_up</span> 8 Berjalan
                    </span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">apartment</span>
                </div>
            </div>

            <!-- Stat 2 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pengadaan (RFQ)</p>
                    <h3 class="text-3xl font-bold text-slate-900 mt-1">24</h3>
                    <span class="text-xs text-amber-600 font-medium inline-flex items-center gap-1 mt-2">
                        <span class="material-symbols-outlined text-sm">pending_actions</span> 5 Perlu Review
                    </span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">request_quote</span>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Vendor</p>
                    <h3 class="text-3xl font-bold text-slate-900 mt-1">48</h3>
                    <span class="text-xs text-slate-500 font-medium inline-flex items-center gap-1 mt-2">
                        <span class="material-symbols-outlined text-sm">verified</span> Terverifikasi
                    </span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">local_shipping</span>
                </div>
            </div>

            <!-- Stat 4 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Anggaran Terpakai</p>
                    <h3 class="text-2xl font-bold text-slate-900 mt-1">Rp 2.4B</h3>
                    <span class="text-xs text-slate-500 font-medium inline-flex items-center gap-1 mt-2">
                        68% dari total RAB
                    </span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
                </div>
            </div>
        </div>

        <!-- Content Grid (Table + Activity) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Table Section -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Proyek Aktif</h2>
                        <p class="text-xs text-slate-500">Status pengerjaan proyek konstruksi terbaru</p>
                    </div>
                    <a href="#" class="text-sm font-semibold text-slate-700 hover:text-slate-900">Lihat Semua →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                                <th class="py-3.5 px-6">Nama Proyek</th>
                                <th class="py-3.5 px-4">Lokasi</th>
                                <th class="py-3.5 px-4">Progres</th>
                                <th class="py-3.5 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6 font-semibold text-slate-900">Pembangunan Gedung Kantor A</td>
                                <td class="py-4 px-4 text-slate-500">Jakarta Selatan</td>
                                <td class="py-4 px-4">
                                    <div class="w-full bg-slate-100 rounded-full h-2 max-w-[100px]">
                                        <div class="bg-slate-900 h-2 rounded-full" style="width: 75%"></div>
                                    </div>
                                    <span class="text-xs text-slate-500 mt-1 block">75%</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">On Schedule</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6 font-semibold text-slate-900">Renovasi Jembatan Sektor 4</td>
                                <td class="py-4 px-4 text-slate-500">Bandung</td>
                                <td class="py-4 px-4">
                                    <div class="w-full bg-slate-100 rounded-full h-2 max-w-[100px]">
                                        <div class="bg-amber-500 h-2 rounded-full" style="width: 40%"></div>
                                    </div>
                                    <span class="text-xs text-slate-500 mt-1 block">40%</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Delay</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6 font-semibold text-slate-900">Pengadaan Material Beton Phase 2</td>
                                <td class="py-4 px-4 text-slate-500">Surabaya</td>
                                <td class="py-4 px-4">
                                    <div class="w-full bg-slate-100 rounded-full h-2 max-w-[100px]">
                                        <div class="bg-slate-900 h-2 rounded-full" style="width: 90%"></div>
                                    </div>
                                    <span class="text-xs text-slate-500 mt-1 block">90%</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Final Review</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Activity Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Aktivitas Terakhir</h2>
                    <p class="text-xs text-slate-500">Pembaruan terkini sistem pengadaan</p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center shrink-0 mt-0.5">
                            <span class="material-symbols-outlined text-slate-700 text-sm">description</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">RFQ #1042 diterbitkan</p>
                            <p class="text-xs text-slate-400">2 jam yang lalu oleh Admin</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0 mt-0.5">
                            <span class="material-symbols-outlined text-emerald-600 text-sm">check_circle</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">Penawaran PT Semen Jaya disetujui</p>
                            <p class="text-xs text-slate-400">5 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center shrink-0 mt-0.5">
                            <span class="material-symbols-outlined text-blue-600 text-sm">group_add</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">Vendor baru mendaftar</p>
                            <p class="text-xs text-slate-400">Kemarin pada 16:45</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <a href="#" class="w-full py-2.5 px-4 bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200 flex items-center justify-center gap-2 transition">
                        <span>Lihat Log Pengadaan</span>
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
