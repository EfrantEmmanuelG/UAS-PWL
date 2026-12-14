<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peralatan extends Model
{
    protected $fillable = ['kode_alat', 'nama_alat', 'kategori', 'stok', 'kondisi'];

    public function transaksi()
    {
        return $this->hasMany(transaksi_peminjaman::class, 'peralatan_id');
    }
}
