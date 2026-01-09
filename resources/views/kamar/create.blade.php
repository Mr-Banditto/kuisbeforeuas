@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Tambah Kamar Baru</h1>
    <form action="{{ route('kamar.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700">Nomor Kamar</label>
            <input type="text" name="nomor_kamar" class="w-full border rounded p-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Contoh: A01" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Tipe</label>
            <select name="tipe" class="w-full border rounded p-2">
                <option value="standard">Standard</option>
                <option value="deluxe">Deluxe</option>
                <option value="vip">VIP</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Harga Bulanan</label>
            <input type="number" name="harga_bulanan" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Fasilitas</label>
            <textarea name="fasilitas" class="w-full border rounded p-2"></textarea>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-bold hover:bg-indigo-700">Simpan Kamar</button>
    </form>
</div>
@endsection