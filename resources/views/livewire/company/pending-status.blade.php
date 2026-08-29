<div class="min-h-screen bg-slate-50 py-10 px-4">
    <div class="max-w-2xl mx-auto space-y-6">

        @if ($company->status === 'pending')
            <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-xl p-4 text-sm flex items-start gap-3">
                <span class="material-symbols-outlined text-lg">hourglass_top</span>
                <div>
                    <strong>Menunggu Verifikasi.</strong> Perusahaan Anda sedang direview oleh admin. Anda tetap bisa mengubah data di bawah ini selama menunggu.
                </div>
            </div>
        @elseif ($company->status === 'rejected')
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 text-sm flex items-start gap-3">
                <span class="material-symbols-outlined text-lg">cancel</span>
                <div>
                    <strong>Pendaftaran Ditolak.</strong>
                    @if ($company->rejection_reason)
                        Alasan: {{ $company->rejection_reason }}
                    @endif
                    <br>Silakan perbaiki data di bawah ini, sistem akan otomatis mengajukan ulang untuk direview kembali.
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Data Perusahaan</h2>

            <form wire:submit.prevent="updateCompany" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Resmi Perusahaan</label>
                    <input type="text" wire:model="nama_resmi" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent">
                    @error('nama_resmi') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Komersial</label>
                    <input type="text" wire:model="nama_komersial" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Bentuk Badan Usaha</label>
                    <input type="text" wire:model="bentuk_badan_usaha" placeholder="PT, CV, Firma, dll" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent">
                    @error('bentuk_badan_usaha') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">NIB</label>
                        <input type="text" wire:model="nib" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent">
                        @error('nib') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">NPWP</label>
                        <input type="text" wire:model="npwp" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent">
                        @error('npwp') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Lengkap</label>
                    <textarea wire:model="alamat_lengkap" rows="3" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent"></textarea>
                    @error('alamat_lengkap') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Email Perusahaan</label>
                        <input type="email" wire:model="email_perusahaan" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent">
                        @error('email_perusahaan') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Telepon</label>
                        <input type="text" wire:model="nomor_telepon" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent">
                        @error('nomor_telepon') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit"
                    wire:loading.attr="disabled"
                    wire:target="updateCompany"
                    class="w-full py-3 px-4 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition disabled:opacity-60">
                    <span wire:loading.remove wire:target="updateCompany">Simpan Perubahan</span>
                    <span wire:loading wire:target="updateCompany">Menyimpan...</span>
                </button>
            </form>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-xs font-semibold text-slate-500 hover:text-slate-700">Keluar dari akun</button>
        </form>
    </div>
</div>