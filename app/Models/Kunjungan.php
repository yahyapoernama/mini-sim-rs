<?php

namespace App\Models;

use App\Models\Master\Dokter;
use App\Models\Master\Penjamin;
use App\Models\Master\Poli;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    protected $table = 'kunjungans';

    protected $fillable = [
        'no_registrasikunjungan',
        'no_rm',
        'tanggal_kunjungan',
        'kode_dokter',
        'poli',
        'instalasi',
        'penjamin_id',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'no_rm', 'no_rm');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'kode_dokter', 'kode_dokter');
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli', 'kode_poli');
    }

    public function penjamin(): BelongsTo
    {
        return $this->belongsTo(Penjamin::class, 'penjamin_id', 'id');
    }
}
