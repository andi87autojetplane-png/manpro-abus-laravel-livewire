<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $table = 'cities';

    protected $fillable = [
        'province_id',
        'city_code',
        'name_lengkap',
        'jenis', // KABUPATEN / KOTA
        'name',
    ];

    /**
     * Relasi ke Provinsi (Province) induknya.
     */
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    /**
     * Relasi ke daftar Kecamatan (District) di bawah kabupaten/kota ini.
     */
    public function districts()
    {
        return $this->hasMany(District::class);
    }
}
