<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KontrakSewa;
use App\Models\Kamar;
use App\Models\Penyewa;

class KontrakSewaController extends Controller
{
    public function index()
    {
        $kontraks = KontrakSewa::with(['penyewa', 'kamar'])->get();
        return view('kontrak.index', compact('kontraks'));
    }

    public function create()
    {
        $kamars = Kamar::where('status', 'tersedia')->get();
        $penyewas = Penyewa::all();
        return view('kontrak.create', compact('kamars', 'penyewas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyewa_id' => 'required',
            'kamar_id' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'harga_bulanan' => 'required|numeric',
        ]);

        KontrakSewa::create($request->all());

        Kamar::where('id', $request->kamar_id)->update(['status' => 'terisi']);

        return redirect()->route('kontrak.index')->with('success', 'Kontrak berhasil dibuat dan Kamar telah terisi!');
    }

    public function destroy($id)
    {
        $kontrak = KontrakSewa::findOrFail($id);
        
        Kamar::where('id', $kontrak->kamar_id)->update(['status' => 'tersedia']);
        
        $kontrak->delete();
        return redirect()->route('kontrak.index')->with('success', 'Kontrak dihapus dan Kamar kembali tersedia.');
    }
}