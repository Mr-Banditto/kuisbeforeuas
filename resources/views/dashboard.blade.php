@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Statistik</h1>
<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-indigo-500">
        <div class="text-gray-500 text-sm">Total Kamar</div>
        <div class="text-3xl font-bold">{{ $total_kamar }}</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
        <div class="text-gray-500 text-sm">Kamar Tersedia</div>
        <div class="text-3xl font-bold text-green-600">{{ $tersedia }}</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-red-500">
        <div class="text-gray-500 text-sm">Kamar Terisi</div>
        <div class="text-3xl font-bold text-red-600">{{ $terisi }}</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-yellow-500">
        <div class="text-gray-500 text-sm">Total Pendapatan</div>
        <div class="text-3xl font-bold text-indigo-700">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
    </div>
</div>
@endsection