<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data akun untuk Role Internal System
        $internalUsers = [
            [
                'name'     => 'Super Administrator',
                'username' => 'autojetplane',
                'email'    => 'andi87.autojetplane@gmail.com',
                'password' => '@Srf684950',
                'role'     => 'super-admin',
            ],
            [
                'name'     => 'System Support',
                'username' => 'systemsupport',
                'email'    => 'support@constructpro.id',
                'password' => 'password123',
                'role'     => 'system-support',
            ],
            [
                'name'     => 'System Auditor',
                'username' => 'systemauditor',
                'email'    => 'auditor@constructpro.id',
                'password' => 'password123',
                'role'     => 'system-auditor',
            ],
        ];

        foreach ($internalUsers as $data) {
            // Buat user jika email belum terdaftar
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'              => $data['name'],
                    'password'          => Hash::make($data['password']),
                    'email_verified_at' => now(),
                ]
            );

            // Assign role Spatie ke user
            $user->assignRole($data['role']);
        }
    }
}