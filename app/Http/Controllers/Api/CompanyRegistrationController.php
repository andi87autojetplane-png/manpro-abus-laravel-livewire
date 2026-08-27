<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CompanyRegistrationController extends Controller
{
    public function register(Request $request)
    {
        // 1. Validasi Input Data
        $validator = Validator::make($request->all(), [
            // Validasi Perusahaan
            'company.bentuk_badan_usaha' => 'required|string|max:50',
            'company.nama_resmi' => 'required|string|max:150',
            'company.nama_komersial' => 'nullable|string|max:150',
            'company.nib' => 'nullable|string|max:50|unique:companies,nib',
            'company.npwp' => 'nullable|string|max:50|unique:companies,npwp',
            'company.alamat_lengkap' => 'required|string',
            'company.village_code' => 'required|exists:villages,village_code', // Menggunakan Kode Kemendagri
            'company.email_perusahaan' => 'required|email|max:100',
            'company.nomor_telepon' => 'required|string|max:50',

            // Validasi User (Admin / Pendaftar Pertama)
            'user.name' => 'required|string|max:100',
            'user.username' => 'required|string|max:50|unique:users,username',
            'user.email' => 'required|email|max:100|unique:users,email',
            'user.phone_number' => 'required|string|max:20|unique:users,phone_number',
            'user.password' => 'required|string|min:8|confirmed', // Pastikan ada password_confirmation di request

            // Validasi Role (Bisa dipassing dari frontend atau diset default di backend)
            'user.role' => 'nullable|string|exists:roles,name'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. Mulai Database Transaction
        DB::beginTransaction();

        try {
            // A. Cari ID Desa berdasarkan kode kemendagri
            $village = Village::where('village_code', $request->input('company.village_code'))->firstOrFail();

            // B. Buat Data Perusahaan (Tenant)
            $companyData = $request->input('company');
            $company = Company::create([
                'system_type' => 'tenant',
                'bentuk_badan_usaha' => $companyData['bentuk_badan_usaha'],
                'nama_resmi' => $companyData['nama_resmi'],
                'nama_komersial' => $companyData['nama_komersial'] ?? null,
                'nib' => $companyData['nib'] ?? null,
                'npwp' => $companyData['npwp'] ?? null,
                'alamat_lengkap' => $companyData['alamat_lengkap'],
                'village_id' => $village->id, // Convert dari village_code ke village_id
                'email_perusahaan' => $companyData['email_perusahaan'],
                'nomor_telepon' => $companyData['nomor_telepon'],
                'is_active' => true,
            ]);

            // C. Buat Data User (Admin) terhubung dengan Company
            $userData = $request->input('user');
            $user = User::create([
                'company_id' => $company->id, // Hubungkan user ke perusahaan baru
                'name' => $userData['name'],
                'username' => $userData['username'],
                'email' => $userData['email'],
                'phone_number' => $userData['phone_number'],
                'password' => Hash::make($userData['password']),
                'is_active' => true,
            ]);

            // D. Assign Role ke User (Memanfaatkan Spatie Permission HasRoles dari Model Anda)
            // Misalnya diset secara default sebagai 'Admin Perusahaan' atau mengambil input request
            $roleToAssign = $userData['role'] ?? 'Admin Perusahaan';
            $user->assignRole($roleToAssign);

            // 3. Commit Transaksi (Simpan Permanen)
            DB::commit();

            // Generate token untuk langsung login (opsional)
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Perusahaan dan Akun User berhasil didaftarkan.',
                'data' => [
                    'company' => $company,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'roles' => $user->getRoleNames(),
                    ],
                    'token' => $token
                ]
            ], 201);

        } catch (\Exception $e) {
            // Rollback jika ada error/kegagalan (tidak ada data setengah matang)
            DB::rollBack();
            return response()->json([
                'message' => 'Terjadi kesalahan saat mendaftar.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
