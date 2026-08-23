<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyimpan minat pendaftaran perusahaan dari landing page (form "Daftar Perusahaan").
     * Tim sales/onboarding bisa menindaklanjuti dari sini sebelum akun perusahaan
     * resmi dibuat di sistem multi-tenant.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('company_size')->nullable(); // kecil / menengah / besar
            $table->timestamp('contacted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
