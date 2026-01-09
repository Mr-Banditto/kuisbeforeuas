<?php
namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\Request;

class PenyewaController extends Controller
{
    public function index()
    {
        $penyewas = \App\Models\Penyewa::all(); // Mengambil semua data penyewa
        return view('penyewa.index', compact('penyewas')); // Pastikan memanggil penyewa.index
    }

    public function create()
    {
        return view('penyewa.create');
    }

    public function store(Request $request)
    {
        // ... baris validasi tetap sama ...

        \App\Models\Penyewa::create($request->all());

        // Setelah simpan, redirect ke halaman index
        return redirect()->route('penyewa.index')->with('success', 'Penyewa berhasil ditambahkan!');
    }
    public function edit($id)
    {
        $penyewa = \App\Models\Penyewa::findOrFail($id);
        return view('penyewa.edit', compact('penyewa'));
    }

    // 2. Memproses Update Data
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

    // 3. Menghapus Data
    public function destroy($id)
    {
        $penyewa = \App\Models\Penyewa::findOrFail($id);
        
        // Opsional: Cek apakah penyewa punya kontrak aktif (sesuai soal)
        // Jika Anda sudah buat relasinya di Model, gunakan ini:
        // if($penyewa->kontrakSewa()->where('status', 'aktif')->exists()) {
        //     return redirect()->back()->with('error', 'Penyewa tidak bisa dihapus karena masih ada kontrak aktif!');
        // }

        $penyewa->delete();
        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil dihapus!');
    }


}