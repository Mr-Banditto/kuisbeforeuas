@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Daftar Kamar</h1>
    <a href="{{ route('kamar.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ Tambah Kamar</a>
</div>

<div class="bg-white shadow overflow-hidden rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Kamar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($kamars as $k)
            <tr>
                <td class="px-6 py-4 font-bold">{{ $k->nomor_kamar }}</td>
                <td class="px-6 py-4 uppercase text-sm">{{ $k->tipe }}</td>
                <td class="px-6 py-4 italic text-gray-600">Rp {{ number_format($k->harga_bulanan) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $k->status == 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $k->status }}
                    </span>
                </td>
                    <td class="px-6 py-4 flex space-x-2">
                    <!-- Tombol Edit (Ini pakai <a> karena GET) -->
                    <a href="{{ route('kamar.edit', $k->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>

                    <!-- Tombol Hapus (WAJIB pakai <form> karena DELETE) -->
                    <form action="{{ route('kamar.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection