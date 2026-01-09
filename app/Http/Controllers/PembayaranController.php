<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\KontrakSewa;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with(['kontrakSewa.penyewa', 'kontrakSewa.kamar'])->get();
        return view('pembayaran.index', compact('pembayarans'));
    }

    public function create()
    {
        $kontraks = KontrakSewa::with(['penyewa', 'kamar'])->where('status', 'aktif')->get();
        return view('pembayaran.create', compact('kontraks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kontrak_sewa_id' => 'required',
            'bulan' => 'required|numeric|min:1|max:12',
            'tahun' => 'required|numeric|digits:4',
            'jumlah_bayar' => 'required|numeric',
            'tanggal_bayar' => 'required|date',
            'status' => 'required',
        ]);

        Pembayaran::create($request->all());

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dicatat!');
    }

    // 4. Hapus Pembayaran
    public function destroy($id)
    {
        Pembayaran::findOrFail($id)->delete();
        return redirect()->route('pembayaran.index')->with('success', 'Catatan pembayaran dihapus.');
    }
}