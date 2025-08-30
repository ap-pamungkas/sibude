<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = "transaksi";

    protected $fillable = [
        'tanggal_transaksi', 'total_harga'
    ];

    public function transaksiBarangs()
    {
        return $this->hasMany(TransaksiBarang::class, 'transaksi_id');
    }
}
