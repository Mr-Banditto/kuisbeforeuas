<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kost Pak Budi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16 items-center">
                <div class="text-xl font-bold">KostDigital</div>
                <div class="flex space-x-4">
                    <a href="{{ route('dashboard') }}" class="hover:bg-indigo-700 px-3 py-2 rounded">Dashboard</a>
                    <a href="{{ route('kamar.index') }}" class="hover:bg-indigo-700 px-3 py-2 rounded">Kamar</a>
                    <a href="{{ route('penyewa.index') }}" class="hover:bg-indigo-700 px-3 py-2 rounded">Penyewa</a>
                    <a href="{{ route('kontrak.index') }}" class="hover:bg-indigo-700 px-3 py-2 rounded">Kontrak</a>
                    <a href="{{ route('pembayaran.index') }}" class="hover:bg-indigo-700 px-3 py-2 rounded">Pembayaran</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded mb-4">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>