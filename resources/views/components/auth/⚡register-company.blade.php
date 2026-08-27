<div>
    <form wire:submit="register">

        <!-- Pesan Error Sistem -->
        @if (session()->has('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <h3>Data Perusahaan</h3>
        <hr>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Bentuk Badan Usaha</label>
                <select wire:model="bentuk_badan_usaha" class="form-control">
                    <option value="">-- Pilih Bentuk --</option>
                    <option value="PT">PT</option>
                    <option value="CV">CV</option>
                    <option value="Firma">Firma</option>
                    <option value="Perorangan">Perorangan</option>
                </select>
                @error('bentuk_badan_usaha') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Nama Resmi Perusahaan</label>
                <input type="text" wire:model="nama_resmi" class="form-control">
                @error('nama_resmi') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Nomor Induk Berusaha (NIB)</label>
                <input type="text" wire:model="nib" class="form-control">
                @error('nib') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Email Perusahaan</label>
                <input type="email" wire:model="email_perusahaan" class="form-control">
                @error('email_perusahaan') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

             <div class="col-md-12 mb-3">
                <label>Nomor Telepon</label>
                <input type="text" wire:model="nomor_telepon" class="form-control">
                @error('nomor_telepon') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <h4 class="mt-4">Alamat & Wilayah (Kode Kemendagri)</h4>
        <div class="row">
            <!-- Cascading Dropdowns -->
            <div class="col-md-3 mb-3">
                <label>Provinsi</label>
                <select wire:model.live="selectedProvince" class="form-control">
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach($provinces as $province)
                        <option value="{{ $province->province_code }}">{{ $province->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label>Kota/Kabupaten</label>
                <select wire:model.live="selectedCity" class="form-control" {{ is_null($selectedProvince) ? 'disabled' : '' }}>
                    <option value="">-- Pilih Kota/Kab. --</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->city_code }}">{{ $city->jenis }} {{ $city->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label>Kecamatan</label>
                <select wire:model.live="selectedDistrict" class="form-control" {{ is_null($selectedCity) ? 'disabled' : '' }}>
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->district_code }}">{{ $district->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label>Desa/Kelurahan</label>
                <select wire:model="selectedVillage" class="form-control" {{ is_null($selectedDistrict) ? 'disabled' : '' }}>
                    <option value="">-- Pilih Desa/Kel. --</option>
                    @foreach($villages as $village)
                        <option value="{{ $village->village_code }}">{{ $village->name }}</option>
                    @endforeach
                </select>
                @error('selectedVillage') <span class="text-danger">Wilayah wajib dipilih.</span> @enderror
            </div>

            <div class="col-md-12 mb-3">
                <label>Alamat Lengkap (Jalan, Gedung, dll)</label>
                <textarea wire:model="alamat_lengkap" class="form-control" rows="2"></textarea>
                @error('alamat_lengkap') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <h3 class="mt-5">Data Pemilik / Admin Pertama</h3>
        <hr>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nama Lengkap</label>
                <input type="text" wire:model="name" class="form-control">
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Username (Untuk Login)</label>
                <input type="text" wire:model="username" class="form-control">
                @error('username') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Email Pribadi</label>
                <input type="email" wire:model="email" class="form-control">
                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Nomor HP (WhatsApp)</label>
                <input type="text" wire:model="phone_number" class="form-control">
                @error('phone_number') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Password</label>
                <input type="password" wire:model="password" class="form-control">
                @error('password') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Konfirmasi Password</label>
                <input type="password" wire:model="password_confirmation" class="form-control">
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-4 w-100">
            <span wire:loading.remove wire:target="register">Daftar Perusahaan Sekarang</span>
            <span wire:loading wire:target="register">Memproses Pendaftaran...</span>
        </button>
    </form>
</div>
