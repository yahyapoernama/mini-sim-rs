<?php

namespace App\Http\Services;

use App\Models\Pasien;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PasienService
{
    public function createPasien($requestData)
    {
        return DB::transaction(function ($query) use ($requestData) {
            Pasien::create([
                'no_rm' => $requestData['no_rm'],
                'nama_pasien' => $requestData['nama_pasien'],
                'tanggal_lahir' => $requestData['tanggal_lahir'],
                'jenis_kelamin' => $requestData['jenis_kelamin'],
                'alamat' => $requestData['alamat'],
            ]);
        });
    }
    
    public function updatePasien($requestData, $pasien)
    {
        return DB::transaction(function ($query) use ($requestData, $pasien) {
            $pasien->update([
                'no_rm' => $requestData['no_rm'],
                'nama_pasien' => $requestData['nama_pasien'],
                'tanggal_lahir' => $requestData['tanggal_lahir'],
                'jenis_kelamin' => $requestData['jenis_kelamin'],
                'alamat' => $requestData['alamat'],
            ]);
        });
    }
    
    public function deletePasien($pasien)
    {
        return DB::transaction(function ($query) use ($pasien) {
            $pasien->delete();
        });
    }
}