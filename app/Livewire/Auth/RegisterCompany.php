<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\Province;
use App\Models\City;
use App\Models\District;
use App\Models\Village;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('layouts.guest')]
class RegisterCompany extends Component
{
    // --- State Perusahaan ---
    public $bentuk_badan_usaha = '';
    public $nama_resmi = '';
    public $nama_komersial = '';
    public $nib = '';
    public $npwp = '';
    public $alamat_lengkap = '';
    public $nomor_telepon = '';
    public $email_perusahaan = '';

    // --- State User (Admin) ---
    public $name = '';
    public $username = '';
    public $email = '';
    public $phone_number = '';
    public $password = '';
    public $password_confirmation = '';

    // --- State Wilayah Berjenjang ---
    public $provinces = [];
    public $cities = [];
    public $districts = [];
    public $villages = [];

    public $selectedProvince = null;
    public $selectedCity = null;
    public $selectedDistrict = null;
    public $selectedVillage = null; // Ini adalah village_code kemendagri

    // --- Validasi ---
    protected function rules()
    {
        return [
            'bentuk_badan_usaha' => 'required|string|max:50',
            'nama_resmi' => 'required|string|max:150',
            'nib' => 'nullable|string|max:50|unique:companies,nib',
            'npwp' => 'nullable|string|max:50|unique:companies,npwp',
            'alamat_lengkap' => 'required|string',
            'selectedVillage' => 'required|exists:villages,village_code',
            'email_perusahaan' => 'required|email|max:100',
            'nomor_telepon' => 'required|string|max:50',

            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'phone_number' => 'required|string|max:20|unique:users,phone_number',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    // --- Lifecycle Mount ---
    public function mount()
    {
        // Pertama kali load, ambil semua data provinsi
        $this->provinces = Province::orderBy('name', 'asc')->get();
    }

    // --- Cascading Dropdown Hooks ---
    public function updatedSelectedProvince($provinceCode)
    {
        $this->cities = City::whereHas('province', function ($query) use ($provinceCode) {
            $query->where('province_code', $provinceCode);
        })->orderBy('name', 'asc')->get();

        // Reset state di bawahnya
        $this->reset(['selectedCity', 'selectedDistrict', 'selectedVillage', 'districts', 'villages']);
    }

    public function updatedSelectedCity($cityCode)
    {
        $this->districts = District::whereHas('city', function ($query) use ($cityCode) {
            $query->where('city_code', $cityCode);
        })->orderBy('name', 'asc')->get();

        $this->reset(['selectedDistrict', 'selectedVillage', 'villages']);
    }

    public function updatedSelectedDistrict($districtCode)
    {
        $this->villages = Village::whereHas('district', function ($query) use ($districtCode) {
            $query->where('district_code', $districtCode);
        })->orderBy('name', 'asc')->get();

        $this->reset(['selectedVillage']);
    }

    // --- Proses Submit Registrasi ---
    public function register()
    {
        $this->validate();

        DB::beginTransaction();

        try {
            // 1. Cari ID Desa berdasarkan kode kemendagri dari pilihan dropdown
            $village = Village::where('village_code', $this->selectedVillage)->firstOrFail();

            // 2. Buat Data Perusahaan[cite: 1]
            $company = Company::create([
                'system_type' => 'tenant',
                'bentuk_badan_usaha' => $this->bentuk_badan_usaha,
                'nama_resmi' => $this->nama_resmi,
                'nama_komersial' => $this->nama_komersial,
                'nib' => $this->nib,
                'npwp' => $this->npwp,
                'alamat_lengkap' => $this->alamat_lengkap,
                'village_id' => $village->id,
                'email_perusahaan' => $this->email_perusahaan,
                'nomor_telepon' => $this->nomor_telepon,
                'is_active' => true,
                'status' => 'pending', // Menunggu approval admin
            ]);

            // 3. Buat Data User (Pemilik/Admin)[cite: 2]
            $user = User::create([
                'company_id' => $company->id,
                'name' => $this->name,
                'username' => $this->username,
                'email' => $this->email,
                'phone_number' => $this->phone_number,
                'password' => Hash::make($this->password),
                'is_active' => true,
            ]);

            // 4. Assign Role menggunakan Spatie (Asumsi trait HasRoles terpasang[cite: 4])
            $user->assignRole('company-admin');

            DB::commit();

            // 5. Auto Login user yang baru daftar
            Auth::login($user);
            session()->regenerate();

            // 6. Redirect ke halaman Dashboard menggunakan navigasi Livewire
            return $this->redirect(route('company.pending'), navigate: true);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.auth.register-company');
    }
}
