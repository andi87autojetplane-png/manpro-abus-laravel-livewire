{{-- resources/views/livewire/company/pending-status.blade.php --}}
<div class="min-h-screen bg-slate-50 py-10 px-4">
    <div class="max-w-2xl mx-auto space-y-6">

        @if ($company->status === 'pending')
            <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-xl p-4 text-sm">
                <strong>Menunggu Verifikasi.</strong> Perusahaan Anda sedang direview oleh admin. Anda tetap bisa mengubah data di bawah ini selama menunggu.
            </div>
        @elseif ($company->status === 'rejected')
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 text-sm">
                <strong>Pendaftaran Ditolak.</strong>
                @if ($company->rejection_reason)
                    Alasan: {{ $company->rejection_reason }}
                @endif
                <br>Silakan perbaiki data di bawah ini, sistem akan otomatis mengajukan ulang untuk direview kembali.
            </div>
        @endif

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-3 text-sm">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Data Perusahaan</h2>
            <form wire:submit="updateCompany" class="space-y-4">
                <input type="text" wire:model="nama_resmi" placeholder="Nama Resmi Perusahaan" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                @error('nama_resmi') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                <input type="text" wire:model="nama_komersial" placeholder="Nama Komersial" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">

                <input type="text" wire:model="bentuk_badan_usaha" placeholder="Bentuk Badan Usaha" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                @error('bentuk_badan_usaha') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                <input type="text" wire:model="nib" placeholder="NIB" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                @error('nib') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                <input type="text" wire:model="npwp" placeholder="NPWP" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                @error('npwp') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                <textarea wire:model="alamat_lengkap" placeholder="Alamat Lengkap" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl"></textarea>
                @error('alamat_lengkap') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                <input type="email" wire:model="email_perusahaan" placeholder="Email Perusahaan" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                @error('email_perusahaan') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                <input type="text" wire:model="nomor_telepon" placeholder="Nomor Telepon" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                @error('nomor_telepon') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm rounded-xl">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>