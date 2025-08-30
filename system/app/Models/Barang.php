<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = "barang";

    protected $fillable = [
        'nama_barang', 'harga', 'stok', 'tanggal_masuk'
    ];


    public function transaksiBarangs()
    {
        return $this->hasMany(TransaksiBarang::class, 'barang_id');
    }


}
