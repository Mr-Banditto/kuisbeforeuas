<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    // Mengatur nama tabel secara manual karena Laravel biasanya mencari jamak (kamars)
    protected $table = 'kamar'; 
    
    // Mengizinkan semua kolom diisi
    protected $guarded = [];

    // Relasi: Satu kamar bisa punya banyak riwayat kontrak
    public function kontrakSewa()
    {
        return $this->hasMany(KontrakSewa::class, 'kamar_id');
    }
}