@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Riwayat Pembayaran</h1>
    <a href="{{ route('pembayaran.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ Catat Pembayaran Baru</a>
</div>

<div class="bg-white shadow overflow-hidden rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penyewa / Kamar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Bayar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nominal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($pembayarans as $p)
            <tr>
                <td class="px-6 py-4">
                    <div class="text-sm font-bold">{{ $p->kontrakSewa->penyewa->nama_lengkap }}</div>
                    <div class="text-xs text-indigo-600">Kamar {{ $p->kontrakSewa->kamar->nomor_kamar }}</div>
                </td>
                <td class="px-6 py-4 text-sm">
                    {{ \Carbon\Carbon::create()->month($p->bulan)->format('F') }} {{ $p->tahun }}
                </td>
                <td class="px-6 py-4 text-sm">
                    {{ date('d M Y', strtotime($p->tanggal_bayar)) }}
                </td>
                <td class="px-6 py-4 text-sm font-bold text-green-600">
                    Rp {{ number_format($p->jumlah_bayar) }}
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 {{ $p->status == 'lunas' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} rounded-full text-xs font-bold">
                        {{ $p->status }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <form action="{{ route('pembayaran.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 text-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada riwayat pembayaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection