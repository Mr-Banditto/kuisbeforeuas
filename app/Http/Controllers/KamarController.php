<?php
namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index() {
        $kamars = Kamar::all();
        return view('kamar.index', compact('kamars'));
    }

    public function create() {
        return view('kamar.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamar',
            'harga_bulanan' => 'required|numeric',
        ]);

        Kamar::create($request->all());
        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil ditambah');
    }

    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_kamar' => 'required|max:10|unique:kamar,nomor_kamar,'.$id,
            'harga_bulanan' => 'required|numeric',
        ]);

        $kamar = Kamar::findOrFail($id);
        $kamar->update($request->all());

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);

        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil dihapus');
    }
}