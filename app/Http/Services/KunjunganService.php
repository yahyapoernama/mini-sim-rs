<?php

namespace App\Http\Services;

use App\Models\DetailTransaksi;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Transaksi;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class KunjunganService
{
    public function createKunjungan($requestData)
    {
        return DB::transaction(function ($query) use ($requestData) {
            Kunjungan::create([
                'no_registrasikunjungan' => $requestData['no_registrasikunjungan'],
                'no_rm' => $requestData['no_rm'],
                'tanggal_kunjungan' => $requestData['tanggal_kunjungan'],
                'kode_dokter' => $requestData['kode_dokter'],
                'poli' => $requestData['poli'],
                'instalasi' => $requestData['instalasi'],
                'penjamin_id' => $requestData['penjamin_id'],
            ]);

            Transaksi::create([
                'no_transaksi' => $requestData['no_registrasikunjungan'],
                'no_registrasikunjungan' => $requestData['no_registrasikunjungan'],
                'total_harga' => $requestData['total_harga'],
            ]);

            foreach ($requestData['transaksi']['nama_tindakan'] as $key => $value) {
                if ($value != null || $value != '') {
                    DetailTransaksi::create([
                        'no_transaksi' => $requestData['no_registrasikunjungan'],
                        'nama_tindakan' => $value,
                        'harga' => $requestData['transaksi']['harga'][$key],
                        'qty' => $requestData['transaksi']['qty'][$key],
                        'subtotal' => $requestData['transaksi']['subtotal'][$key],
                    ]);
                }
            }
        });
    }
    
    public function updateKunjungan($requestData, $kunjungan)
    {
        return DB::transaction(function ($query) use ($requestData, $kunjungan) {
            $kunjungan->update([
                'no_rm' => $requestData['no_rm'],
                'tanggal_kunjungan' => $requestData['tanggal_kunjungan'],
                'kode_dokter' => $requestData['kode_dokter'],
                'poli' => $requestData['poli'],
                'instalasi' => $requestData['instalasi'],
                'penjamin_id' => $requestData['penjamin_id'],
            ]);
        });
    }
    
    public function deleteKunjungan($kunjungan)
    {
        return DB::transaction(function ($query) use ($kunjungan) {
            $kunjungan->delete();
        });
    }
}