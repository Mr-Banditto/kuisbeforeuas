@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Catat Pembayaran Baru</h1>

    <form action="{{ route('pembayaran.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Pilih Kontrak / Penyewa</label>
            <select name="kontrak_sewa_id" class="w-full border rounded p-2 focus:ring-indigo-500" required>
                <option value="">-- Pilih Kontrak --</option>
                @foreach($kontraks as $k)
                    <option value="{{ $k->id }}">
                        {{ $k->penyewa->nama_lengkap }} (Kamar {{ $k->kamar->nomor_kamar }}) - Rp {{ number_format($k->harga_bulanan) }}/bln
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Bulan</label>
                <select name="bulan" class="w-full border rounded p-2">
                    @for($i=1; $i<=12; $i++)
                        <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Tahun</label>
                <input type="number" name="tahun" value="{{ date('Y') }}" class="w-full border rounded p-2" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Jumlah Bayar</label>
            <input type="number" name="jumlah_bayar" class="w-full border rounded p-2 font-bold text-green-600" placeholder="Rp" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Tanggal Bayar</label>
            <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Status</label>
            <select name="status" class="w-full border rounded p-2">
                <option value="lunas">Lunas</option>
                <option value="tertunggak">Tertunggak</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Keterangan (Opsional)</label>
            <textarea name="keterangan" rows="2" class="w-full border rounded p-2" placeholder="Catatan tambahan..."></textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('pembayaran.index') }}" class="text-gray-500 py-2">Batal</a>
            <button type="submit" class="bg-indigo-600 text-white px-8 py-2 rounded-lg font-bold hover:bg-indigo-700">
                Simpan Pembayaran
            </button>
        </div>
    </form>
</div>
@endsection