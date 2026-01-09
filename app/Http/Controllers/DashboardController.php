<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $total_kamar = Kamar::count();
        $terisi = Kamar::where('status', 'terisi')->count();
        $tersedia = Kamar::where('status', 'tersedia')->count();
        $pendapatan = Pembayaran::sum('jumlah_bayar');

        return view('dashboard', compact('total_kamar', 'terisi', 'tersedia', 'pendapatan'));
    }
}