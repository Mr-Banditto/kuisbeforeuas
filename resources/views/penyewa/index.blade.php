@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Daftar Penyewa Kost</h1>
    <a href="{{ route('penyewa.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ Tambah Penyewa</a>
</div>

<div class="bg-white shadow overflow-hidden rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. HP</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pekerjaan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KTP</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($penyewas as $p)
            <tr>
                <td class="px-6 py-4">
                    <div class="text-sm font-bold text-gray-900">{{ $p->nama_lengkap }}</div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    {{ $p->nomor_telepon }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    {{ $p->pekerjaan }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    {{ $p->nomor_ktp }}
                </td>
                <td class="px-6 py-4 text-sm font-medium flex space-x-2">
                    <a href="{{ route('penyewa.edit', $p->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                    <form action="{{ route('penyewa.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus penyewa ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada data penyewa.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection