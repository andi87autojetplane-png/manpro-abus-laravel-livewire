<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel companies (Bisa null jika user adalah System Admin platform Anda)
            $table->foreignId('company_id')->nullable()->constrained('companies')->onDelete('cascade');

            $table->string('name', 100);

            // Kolom Multi-Login (Dibuat nullable agar user bisa daftar dengan salah satu saja, tapi tetap unik)
            $table->string('username', 50)->unique()->nullable();
            $table->string('email', 100)->unique()->nullable();
            $table->string('phone_number', 20)->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();

            $table->string('password');

            // Kolom untuk keamanan Lockout
            $table->integer('failed_login_attempts')->default(0);
            $table->unsignedTinyInteger('lockout_cycles')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->boolean('password_reset_required')->default(false);
            $table->boolean('is_active')->default(true);

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
