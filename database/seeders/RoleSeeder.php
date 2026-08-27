<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role; // Sesuaikan dengan model Role Anda (misal: App\Models\Role)

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions (khusus spatie/laravel-permission)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. ROLE INTERNAL SYSTEM (Platform Operator / Developer)
        $internalRoles = [
            'super-admin' => [
                'guard_name' => 'web',
                'description' => 'Akses penuh ke seluruh konfigurasi & data platform'
            ],
            'system-support' => [
                'guard_name' => 'web',
                'description' => 'Tim teknis penanganan kendala & pemeliharaan sistem'
            ],
            'system-auditor' => [
                'guard_name' => 'web',
                'description' => 'Akses read-only untuk audit keamanan & transaksi platform'
            ],
        ];

        // 2. ROLE PERUSAHAAN (Tenant / Manajemen Konstruksi & Pengadaan)
        $companyRoles = [
            'company-admin' => [
                'guard_name' => 'web',
                'description' => 'Pemilik / Penanggung Jawab Utama akun perusahaan'
            ],
            'project-manager' => [
                'guard_name' => 'web',
                'description' => 'Pengelola proyek, penjadwalan, dan pengawasan progres'
            ],
            'site-engineer' => [
                'guard_name' => 'web',
                'description' => 'Pelaksana & pengawas teknis di lapangan'
            ],
            'procurement-officer' => [
                'guard_name' => 'web',
                'description' => 'Pengelola proses lelang, RFQ, PO, dan vendor'
            ],
            'qs-estimator' => [
                'guard_name' => 'web',
                'description' => 'Perencana anggaran (RAB), Quantity Surveyor, & analisis biaya'
            ],
            'finance-manager' => [
                'guard_name' => 'web',
                'description' => 'Pengelola invoice, pembayaran, dan pencatatan keuangan'
            ],
            'warehouse-logistics' => [
                'guard_name' => 'web',
                'description' => 'Pengelola stok material, penerimaan barang, dan gudang'
            ],
        ];

        // 3. ROLE EKSTERNAL (Mitra / Vendor / Klien Proyek)
        $externalRoles = [
            'vendor-supplier' => [
                'guard_name' => 'web',
                'description' => 'Penyedia material / peralatan yang mengikuti proses pengadaan'
            ],
            'subcontractor' => [
                'guard_name' => 'web',
                'description' => 'Mitra kerja pelaksana spesialisasi pekerjaan di lapangan'
            ],
            'client-owner' => [
                'guard_name' => 'web',
                'description' => 'Pemilik proyek (klien) untuk monitoring laporan progres'
            ],
        ];

        // Ambil semua daftar role
        $allRoles = array_merge($internalRoles, $companyRoles, $externalRoles);

        // Seed ke Database
        foreach ($allRoles as $roleName => $details) {
            Role::firstOrCreate(
                [
                    'name' => $roleName,
                    'guard_name' => $details['guard_name']
                ]
            );
        }
    }
}
