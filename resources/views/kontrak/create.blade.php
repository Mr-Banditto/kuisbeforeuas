@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Buat Kontrak Baru</h1>

    <form action="{{ route('kontrak.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Pilih Penyewa</label>
                <select name="penyewa_id" class="w-full border rounded p-2 focus:ring-indigo-500" required>
                    <option value="">-- Pilih Penyewa --</option>
                    @foreach($penyewas as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_lengkap }} ({{ $p->pekerjaan }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Pilih Kamar (Tersedia)</label>
                <select name="kamar_id" class="w-full border rounded p-2 focus:ring-indigo-500" required>
                    <option value="">-- Pilih Kamar --</option>
                    @foreach($kamars as $k)
                        <option value="{{ $k->id }}">Kamar {{ $k->nomor_kamar }} - {{ $k->tipe }} (Rp {{ number_format($k->harga_bulanan) }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="w-full border rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="w-full border rounded p-2" required>
            </div>
        </div>

        <div class="mb-4 mt-4">
            <label class="block text-gray-700 font-bold mb-2">Harga Sewa Disepakati (Per Bulan)</label>
            <input type="number" name="harga_bulanan" class="w-full border rounded p-2 font-bold text-green-600" placeholder="Rp" required>
            <p class="text-xs text-gray-500 mt-1">*Bisa disesuaikan dari harga standar kamar.</p>
        </div>

        <div class="flex justify-between mt-8">
            <a href="{{ route('kontrak.index') }}" class="text-gray-500 py-2">Batal</a>
            <button type="submit" class="bg-indigo-600 text-white px-8 py-2 rounded-lg font-bold hover:bg-indigo-700">
                Buat Kontrak Sekarang
            </button>
        </div>
    </form>
</div>
@endsection