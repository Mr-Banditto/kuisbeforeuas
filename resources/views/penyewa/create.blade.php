@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Registrasi Penyewa Baru</h1>
        <a href="{{ route('penyewa.index') }}" class="text-gray-500 hover:text-gray-700"> Kembali</a>
    </div>

    <form action="{{ route('penyewa.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="w-full border rounded p-2 focus:ring-indigo-500" placeholder="Masukkan nama" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nomor KTP (NIK)</label>
                <input type="text" name="nomor_ktp" class="w-full border rounded p-2 focus:ring-indigo-500" placeholder="16 digit NIK" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Nomor Telepon / WA</label>
            <input type="text" name="nomor_telepon" class="w-full border rounded p-2 focus:ring-indigo-500" placeholder="Contoh: 0812..." required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Pekerjaan</label>
            <input type="text" name="pekerjaan" class="w-full border rounded p-2 focus:ring-indigo-500" placeholder="Mahasiswa / Karyawan / dll" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Alamat Asal (Sesuai KTP)</label>
            <textarea name="alamat_asal" rows="3" class="w-full border rounded p-2 focus:ring-indigo-500" placeholder="Alamat lengkap..." required></textarea>
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-bold hover:bg-indigo-700 transition">
                Daftarkan Penyewa
            </button>
        </div>
    </form>
</div>
@endsection