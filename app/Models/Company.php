<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Village;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'companies';

    protected $fillable = [
        'system_type',
        'bentuk_badan_usaha',
        'nama_resmi',
        'nama_komersial',
        'nib',
        'npwp',
        'no_akta_pendirian',
        'tanggal_akta_pendirian',
        'tahun_pendirian',
        'bidang_usaha',
        'kategori_jumlah_pekerja',
        'alamat_lengkap',
        'village_id',
        'rt',
        'rw',
        'kode_pos',
        'nomor_telepon',
        'email_perusahaan',
        'situs_web',
        'logo',
        'is_active',
    ];

    protected $casts = [
        'tanggal_akta_pendirian' => 'date',
        'tahun_pendirian' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke Users yang bekerja di/terkait dengan perusahaan ini.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relasi ke Village (Kelurahan/Desa) dari tabel wilayah.
     */
    public function village()
    {
        return $this->belongsTo(Village::class);
    }

    /**
     * Scope untuk memfilter perusahaan bertipe 'tenant' (klien).
     */
    public function scopeTenant($query)
    {
        return $query->where('system_type', 'tenant');
    }

    /**
     * Scope untuk memfilter perusahaan bertipe 'system' (pemilik aplikasi).
     */
    public function scopeSystem($query)
    {
        return $query->where('system_type', 'system');
    }

    /**
     * Scope untuk memfilter perusahaan yang aktif saja.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
