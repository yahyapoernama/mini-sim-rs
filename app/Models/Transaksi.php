<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'no_transaksi',
        'no_registrasikunjungan',
        'total_harga',
    ];

    public function detail(): HasMany
    {
        return $this->HasMany(DetailTransaksi::class, 'no_transaksi', 'no_transaksi');
    }
}
