@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Edit Kamar: {{ $kamar->nomor_kamar }}</h1>
    
    <form action="{{ route('kamar.update', $kamar->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- PENTING: Untuk update harus pakai method PUT --}}
        
        <div class="mb-4">
            <label class="block text-gray-700">Nomor Kamar</label>
            <input type="text" name="nomor_kamar" value="{{ $kamar->nomor_kamar }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Tipe</label>
            <select name="tipe" class="w-full border rounded p-2">
                <option value="standard" {{ $kamar->tipe == 'standard' ? 'selected' : '' }}>Standard</option>
                <option value="deluxe" {{ $kamar->tipe == 'deluxe' ? 'selected' : '' }}>Deluxe</option>
                <option value="vip" {{ $kamar->tipe == 'vip' ? 'selected' : '' }}>VIP</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Harga Bulanan</label>
            <input type="number" name="harga_bulanan" value="{{ $kamar->harga_bulanan }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Status</label>
            <select name="status" class="w-full border rounded p-2">
                <option value="tersedia" {{ $kamar->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="terisi" {{ $kamar->status == 'terisi' ? 'selected' : '' }}>Terisi</option>
            </select>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('kamar.index') }}" class="text-gray-600 py-2">Batal</a>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Update Kamar</button>
        </div>
    </form>
</div>
@endsection