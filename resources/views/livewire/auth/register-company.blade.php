<div class="min-h-screen bg-background py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header Branding -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-900 text-white mb-3 shadow-md">
                <span class="material-symbols-outlined text-3xl">corporate_fare</span>
            </div>
            <h1 class="text-3xl font-extrabold text-on-background tracking-tight">Registrasi Perusahaan</h1>
            <p class="mt-2 text-sm text-slate-500">Daftarkan entitas usaha Anda untuk mengakses platform ConstructPro</p>
        </div>

        <!-- Form Card Container -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200/80 overflow-hidden">

            @if (session()->has('error'))
                <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 flex items-center gap-3 text-red-700">
                    <span class="material-symbols-outlined">error</span>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            <form wire:submit="register" class="p-6 md:p-10 space-y-10">

                <!-- SECTION 1: Informasi Perusahaan -->
                <div class="space-y-5">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-700 font-bold text-sm">1</span>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                Profil & Legalitas Perusahaan
                            </h2>
                            <p class="text-xs text-slate-500">Identitas resmi entitas bisnis/badan usaha</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Bentuk Badan Usaha <span class="text-red-500">*</span></label>
                            <select wire:model="bentuk_badan_usaha" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm">
                                <option value="">-- Pilih Bentuk --</option>
                                <option value="PT">PT (Perseroan Terbatas)</option>
                                <option value="CV">CV (Commanditaire Vennootschap)</option>
                                <option value="Firma">Firma</option>
                                <option value="Koperasi">Koperasi</option>
                                <option value="Yayasan">Yayasan</option>
                                <option value="PT Perorangan">PT Perorangan</option>
                            </select>
                            @error('bentuk_badan_usaha') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama Resmi Perusahaan <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="nama_resmi" placeholder="Contoh: PT Bangun Jaya Utama" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('nama_resmi') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama Komersial / Merek</label>
                            <input type="text" wire:model="nama_komersial" placeholder="Nama brand (Opsional)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">NIB (Nomor Induk Berusaha)</label>
                            <input type="text" wire:model="nib" placeholder="13 digit NIB" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('nib') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">NPWP Perusahaan</label>
                            <input type="text" wire:model="npwp" placeholder="00.000.000.0-000.000" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('npwp') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Email Resmi Perusahaan <span class="text-red-500">*</span></label>
                            <input type="email" wire:model="email_perusahaan" placeholder="corporate@company.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('email_perusahaan') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nomor Telepon Kantor <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="nomor_telepon" placeholder="(021) 555-0123 / 0812xxx" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('nomor_telepon') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: Alamat & Wilayah -->
                <div class="space-y-5">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-700 font-bold text-sm">2</span>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                Wilayah & Alamat Operasional
                            </h2>
                            <p class="text-xs text-slate-500">Penentuan domisili hukum sesuai hierarki wilayah Kemendagri</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Provinsi -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Provinsi <span class="text-red-500">*</span></label>
                            <select wire:model.live="selectedProvince" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm">
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->province_code }}">{{ $province->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Kota/Kab -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Kota / Kabupaten <span class="text-red-500">*</span></label>
                            <select wire:model.live="selectedCity" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm disabled:opacity-50 disabled:cursor-not-allowed" {{ is_null($selectedProvince) ? 'disabled' : '' }}>
                                <option value="">-- Pilih Kota/Kab. --</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->city_code }}">{{ $city->jenis }} {{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Kecamatan -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Kecamatan <span class="text-red-500">*</span></label>
                            <select wire:model.live="selectedDistrict" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm disabled:opacity-50 disabled:cursor-not-allowed" {{ is_null($selectedCity) ? 'disabled' : '' }}>
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->district_code }}">{{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Kelurahan/Desa -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Desa / Kelurahan <span class="text-red-500">*</span></label>
                            <select wire:model="selectedVillage" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm disabled:opacity-50 disabled:cursor-not-allowed" {{ is_null($selectedDistrict) ? 'disabled' : '' }}>
                                <option value="">-- Pilih Desa/Kel. --</option>
                                @foreach($villages as $village)
                                    <option value="{{ $village->village_code }}">{{ $village->name }}</option>
                                @endforeach
                            </select>
                            @error('selectedVillage') <span class="text-xs text-red-500 mt-1 block font-medium">Wilayah wajib dipilih.</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea wire:model="alamat_lengkap" rows="3" placeholder="Jl. Raya Utama No. 12, RT 01/RW 02, Gedung A Floor 3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400"></textarea>
                        @error('alamat_lengkap') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- SECTION 3: Akun Administrator -->
                <div class="space-y-5">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-700 font-bold text-sm">3</span>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                Akun Penanggung Jawab / Admin Pertama
                            </h2>
                            <p class="text-xs text-slate-500">Kredensial login utama untuk mengelola hak akses perusahaan</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap Admin <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="name" placeholder="Nama sesuai KTP" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('name') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Username Login <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="username" placeholder="Contoh: admin_bangunjaya" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('username') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Email Pribadi Admin <span class="text-red-500">*</span></label>
                            <input type="email" wire:model="email" placeholder="admin@domain.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('email') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="phone_number" placeholder="081234567890" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('phone_number') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Password <span class="text-red-500">*</span></label>
                            <input type="password" wire:model="password" placeholder="Minimal 8 karakter" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                            @error('password') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Konfirmasi Password <span class="text-red-500">*</span></label>
                            <input type="password" wire:model="password_confirmation" placeholder="Ulangi password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-slate-900 focus:ring-1 focus:ring-slate-900 transition text-sm placeholder:text-slate-400">
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="pt-4">
                    <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm shadow-lg shadow-slate-900/10 hover:shadow-slate-900/20 active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="register" class="flex items-center gap-2">
                            <span>Selesaikan Registrasi</span>
                            <span class="material-symbols-outlined text-lg">arrow_forward</span>
                        </span>
                        <span wire:loading wire:target="register" class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg animate-spin">sync</span>
                            <span>Memproses Pendaftaran...</span>
                        </span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
