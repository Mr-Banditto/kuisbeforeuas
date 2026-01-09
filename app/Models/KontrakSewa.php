<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontrakSewa extends Model
{
    protected $table = 'kontrak_sewa';
    protected $guarded = [];

    // Menghubungkan kontrak ke penyewa
    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id');
    }

    // Menghubungkan kontrak ke kamar
    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    // Satu kontrak punya banyak catatan pembayaran bulanan
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'kontrak_sewa_id');
    }
}