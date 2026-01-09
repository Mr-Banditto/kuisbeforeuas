<?php
namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\Request;

class PenyewaController extends Controller
{
    public function index()
    {
        $penyewas = \App\Models\Penyewa::all();
        return view('penyewa.index', compact('penyewas'));
    }

    public function create()
    {
        return view('penyewa.create');
    }

    public function store(Request $request)
    {
        \App\Models\Penyewa::create($request->all());

        return redirect()->route('penyewa.index')->with('success', 'Penyewa berhasil ditambahkan!');
    }
    public function edit($id)
    {
        $penyewa = \App\Models\Penyewa::findOrFail($id);
        return view('penyewa.edit', compact('penyewa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'nomor_ktp' => 'required|unique:penyewa,nomor_ktp,'.$id, // Unik kecuali ID ini sendiri
            'nomor_telepon' => 'required|max:15',
        ]);

        $penyewa = \App\Models\Penyewa::findOrFail($id);
        $penyewa->update($request->all());

        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil diupdate!');
    }

    public function destroy($id)
    {
        $penyewa = \App\Models\Penyewa::findOrFail($id);

        $penyewa->delete();
        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil dihapus!');
    }


}