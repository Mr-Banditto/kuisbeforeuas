<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $guarded = [];

    // Menghubungkan pembayaran kembali ke kontraknya
    public function kontrakSewa()
    {
        return $this->belongsTo(KontrakSewa::class, 'kontrak_sewa_id');
    }
}