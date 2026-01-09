@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Daftar Kontrak Sewa</h1>
    <a href="{{ route('kontrak.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ Buat Kontrak Baru</a>
</div>

<div class="bg-white shadow overflow-hidden rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penyewa</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kamar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durasi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga/Bulan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($kontraks as $k)
            <tr>
                <td class="px-6 py-4 font-bold text-gray-900">{{ $k->penyewa->nama_lengkap }}</td>
                <td class="px-6 py-4 text-indigo-600 font-semibold">Kamar {{ $k->kamar->nomor_kamar }}</td>
                <td class="px-6 py-4 text-sm">
                    {{ date('d M Y', strtotime($k->tanggal_mulai)) }} - <br>
                    {{ date('d M Y', strtotime($k->tanggal_selesai)) }}
                </td>
                <td class="px-6 py-4 text-sm font-semibold text-green-600">
                    Rp {{ number_format($k->harga_bulanan) }}
                </td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full uppercase text-xs font-bold">{{ $k->status }}</span>
                </td>
                <td class="px-6 py-4">
                    <form action="{{ route('kontrak.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kontrak?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Akhiri/Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada kontrak aktif.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection