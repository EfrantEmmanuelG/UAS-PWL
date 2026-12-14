<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi_peminjaman extends Model
{
    protected $table = 'transaksi_peminjamen';
    protected $fillable = ['user_id', 'peralatan_id', 'jumlah', 'tanggal_peminjaman', 'tanggal_kembali', 'status'];

    protected function casts(): array
    {
        return ['tanggal_peminjaman' => 'date', 'tanggal_kembali' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function peralatan()
    {
        return $this->belongsTo(peralatan::class, 'peralatan_id');
    }
}
