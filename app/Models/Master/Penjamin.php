<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;

class Penjamin extends Model
{
    protected $table = 'master_penjamins';

    protected $fillable = [
        'nama_penjamin',
    ];
}
