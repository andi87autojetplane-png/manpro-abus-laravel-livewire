<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\City;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    // 1. Ambil semua Provinsi
    public function getProvinces()
    {
        $provinces = Province::select('id', 'province_code', 'name')->get();
        return response()->json(['data' => $provinces], 200);
    }

    // 2. Ambil Kota/Kabupaten berdasarkan Kode Provinsi
    public function getCities($provinceCode)
    {
        $cities = City::whereHas('province', function ($query) use ($provinceCode) {
            $query->where('province_code', $provinceCode);
        })->select('id', 'city_code', 'name', 'jenis')->get();

        return response()->json(['data' => $cities], 200);
    }

    // 3. Ambil Kecamatan berdasarkan Kode Kota/Kabupaten
    public function getDistricts($cityCode)
    {
        $districts = District::whereHas('city', function ($query) use ($cityCode) {
            $query->where('city_code', $cityCode);
        })->select('id', 'district_code', 'name')->get();

        return response()->json(['data' => $districts], 200);
    }

    // 4. Ambil Desa/Kelurahan berdasarkan Kode Kecamatan
    public function getVillages($districtCode)
    {
        $villages = Village::whereHas('district', function ($query) use ($districtCode) {
            $query->where('district_code', $districtCode);
        })->select('id', 'village_code', 'name')->get();

        return response()->json(['data' => $villages], 200);
    }
}
