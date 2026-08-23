<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('sql/wilayah_indonesia.sql');

        if (file_exists($path)) {
            DB::unprepared(file_get_contents($path));
            $this->command->info('Data wilayah berhasil di-import!');
        }
    }
}
