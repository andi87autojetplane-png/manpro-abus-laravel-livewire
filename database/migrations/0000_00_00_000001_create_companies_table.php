<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->enum('system_type', ['system', 'tenant'])->default('tenant')->comment('Pembeda pemilik aplikasi dan klien');

            // 1. Nama dan Bentuk Perusahaan
            $table->string('bentuk_badan_usaha', 50)->comment('PT, CV, Firma, Koperasi, Yayasan, PT Perorangan, dll');
            $table->string('nama_resmi', 150)->comment('Nama resmi perusahaan');
            $table->string('nama_komersial', 150)->nullable()->comment('Nama komersial atau merek dagang');

            // 2. Legalitas Usaha
            $table->string('nib', 50)->unique()->nullable()->comment('Nomor Induk Berusaha');
            $table->string('npwp', 50)->unique()->nullable()->comment('NPWP Perusahaan');
            $table->string('no_akta_pendirian', 100)->nullable()->comment('Nomor akta pendirian');
            $table->date('tanggal_akta_pendirian')->nullable();

            // 3. Informasi Operasional
            $table->year('tahun_pendirian')->nullable()->comment('Tahun pendirian perusahaan');
            $table->string('bidang_usaha', 150)->nullable()->comment('Bidang atau jenis kegiatan usaha');
            $table->string('kategori_jumlah_pekerja', 50)->nullable()->comment('Estimasi jumlah tenaga kerja');

            $table->text('alamat_lengkap')->nullable()->comment('Nama jalan, nomor gedung, dsb');
            // Hanya simpan village_id (ID Desa/Kelurahan)
            $table->foreignId('village_id')->nullable()->constrained('villages')->onDelete('set null');
            $table->string('rt', 10)->nullable();
            $table->string('rw', 10)->nullable();
            $table->string('kode_pos', 10)->nullable();

            // 5. Kontak Resmi
            $table->string('nomor_telepon', 50)->nullable()->comment('Nomor telepon perusahaan');
            $table->string('email_perusahaan', 100)->nullable()->comment('Alamat email resmi');
            $table->string('situs_web', 150)->nullable()->comment('Situs web perusahaan');

            // Status & Timestamps
           $table->string('logo')->nullable()->comment('Path URL untuk logo perusahaan');
            $table->boolean('is_active')->default(true);

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Fitur soft delete agar data tidak benar-benar hilang saat dihapus
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
