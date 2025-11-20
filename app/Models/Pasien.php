<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    protected $table = 'pasiens';

    protected $fillable = [
        'no_rm',
        'nama_pasien',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat'
    ];

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'no_rm', 'no_rm');
    }
}
