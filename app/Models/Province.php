<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $table = 'provinces';

    protected $fillable = [
        'country_id',
        'province_code',
        'name',
    ];

    /**
     * Relasi ke Kabupaten/Kota (City) di bawah provinsi ini.
     */
    public function cities()
    {
        return $this->hasMany(City::class);
    }

    /**
     * Relasi HasManyThrough ke Kecamatan (District) melalui City (Kabupaten/Kota).
     */
    public function districts()
    {
        return $this->hasManyThrough(District::class, City::class);
    }
}
