<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    protected $table = 'districts';

    protected $fillable = [
        'city_id',
        'district_code',
        'name',
    ];

    /**
     * Relasi ke Kabupaten/Kota (City) induknya.
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Relasi ke Desa/Kelurahan (Village) di bawah kecamatan ini.
     */
    public function villages()
    {
        return $this->hasMany(Village::class);
    }

    /**
     * Relasi HasManyThrough ke Companies melalui Village.
     * Mengambil semua perusahaan yang berada di bawah kecamatan ini.
     */
    public function companies()
    {
        return $this->hasManyThrough(Company::class, Village::class);
    }
}
