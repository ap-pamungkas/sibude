<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiBarang extends Model
{
    protected $table = "transaksi_barang";

    protected $fillable = [
        'transaksi_id', 'barang_id', 'jumlah_terjual', 'harga_satuan',
    ];


    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
