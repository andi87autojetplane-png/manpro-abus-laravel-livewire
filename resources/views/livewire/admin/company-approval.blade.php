<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6">

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Approval Perusahaan</h1>
        <p class="text-sm text-slate-500 mt-1">Tinjau dan setujui pendaftaran perusahaan baru.</p>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                    <th class="py-3.5 px-6">Perusahaan</th>
                    <th class="py-3.5 px-4">Kontak</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($companies as $company)
                    <tr class="hover:bg-slate-50/50 transition align-top">
                        <td class="py-4 px-6">
                            <p class="font-semibold text-slate-900">{{ $company->nama_resmi }}</p>
                            <p class="text-xs text-slate-500">{{ $company->bentuk_badan_usaha }}</p>
                        </td>
                        <td class="py-4 px-4 text-slate-600">
                            <p>{{ $company->email_perusahaan }}</p>
                            <p class="text-xs text-slate-400">{{ $company->nomor_telepon }}</p>
                        </td>
                        <td class="py-4 px-4">
                            @if ($company->status === 'pending')
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Ditolak</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 space-y-2">
                            <div class="flex gap-2">
                                <button wire:click="approve({{ $company->id }})"
                                    wire:confirm="Setujui pendaftaran {{ $company->nama_resmi }}?"
                                    class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">
                                    Setujui
                                </button>
                                <button wire:click="openRejectForm({{ $company->id }})"
                                    class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold rounded-lg">
                                    Tolak
                                </button>
                            </div>

                            @if ($rejectReasonFor === $company->id)
                                <form wire:submit.prevent="reject({{ $company->id }})" class="mt-2 space-y-2">
                                    <textarea wire:model="rejection_reason" rows="2" placeholder="Alasan penolakan..."
                                        class="w-full text-xs px-3 py-2 border border-slate-200 rounded-lg"></textarea>
                                    @error('rejection_reason') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                                    <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white text-xs font-semibold rounded-lg">
                                        Kirim Penolakan
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 px-6 text-center text-slate-400 text-sm">
                            Tidak ada perusahaan yang menunggu approval.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $companies->links() }}
    </div>
</div>