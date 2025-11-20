<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'master_dokters';

    protected $fillable = [
        'kode_dokter',
        'nama_dokter',
    ];
}
