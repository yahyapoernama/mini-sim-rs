<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    protected $table = 'master_polis';

    protected $fillable = [
        'kode_poli',
        'nama_poli',
    ];
}
