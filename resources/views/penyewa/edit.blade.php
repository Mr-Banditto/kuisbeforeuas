@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Edit Data Penyewa</h1>

    <form action="{{ route('penyewa.update', $penyewa->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- PENTING: Untuk Update --}}

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ $penyewa->nama_lengkap }}" class="w-full border rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nomor KTP</label>
                <input type="text" name="nomor_ktp" value="{{ $penyewa->nomor_ktp }}" class="w-full border rounded p-2" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" value="{{ $penyewa->nomor_telepon }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Pekerjaan</label>
            <input type="text" name="pekerjaan" value="{{ $penyewa->pekerjaan }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Alamat Asal</label>
            <textarea name="alamat_asal" rows="3" class="w-full border rounded p-2" required>{{ $penyewa->alamat_asal }}</textarea>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('penyewa.index') }}" class="text-gray-500 py-2">Batal</a>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection