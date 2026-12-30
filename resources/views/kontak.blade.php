<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kontak</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Header / Navbar --}}
    @include('layouts.header')

    {{-- Konten Utama dengan Grid 2 Kolom --}}
    <main class="max-w-5xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
            
            {{-- Kolom Kiri: Informasi Hubungan --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                <h2 class="text-lg font-bold text-gray-800 mb-4">Informasi Hubungan</h2>
                
                <div class="space-y-4 mb-6">
                    <div class="flex items-start gap-3">
                        <span class="p-2 bg-gray-100 rounded-lg text-gray-600">📧</span>
                        <div>
                            <p class="text-xs text-gray-500">Email Utama</p>
                            <p class="text-sm font-medium text-gray-800">Saharanii311@gmail.com</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="p-2 bg-gray-100 rounded-lg text-gray-600">📍</span>
                        <div>
                           <button>hubungi</button> <button>hubungi</button><a href="{{ route('kontak.hubungi') }}" class="px-5 py-2 border-2 border-black bg-white font-bold rounded hover:bg-gray-100 transition">HUBUNGI</a>
                        </div>
                    </div>
                </div>

               
            </div>

            {{-- Kolom Kanan: Kirim Pesan --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                <h2 class="text-lg font-bold text-gray-800 mb-4">Kirim Pesan</h2>
                
                <form action="{{ url('kontak/hubungi') }}" method="POST">
                    @csrf
                    <!-- Input Nama -->
                    <div class="mb-4">
                        <label for="nama" class="block text-xs font-bold text-gray-600 mb-1">Nama</label>
                        <input type="text" id="nama" name="nama" required placeholder="Nama Anda"
                            class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>

                    <!-- Input Isi Pesan -->
                    <div class="mb-6">
                        <label for="pesan" class="block text-xs font-bold text-gray-600 mb-1">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="4" required placeholder="Tuliskan pesan atau catatan..."
                            class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-gray-800"></textarea>
                    </div>

                    <!-- Tombol Kirim & Batalkan -->
                    <div class="flex gap-3">
                        <button type="submit" 
                            class="flex-1 py-3 bg-gray-900 text-white font-medium text-sm rounded-xl hover:bg-gray-800 transition shadow-sm">
                            Kirim Pesan
                        </button>
                        
                        <button type="reset" 
                            class="flex-1 py-3 bg-gray-100 text-gray-700 font-medium text-sm rounded-xl hover:bg-gray-200 transition">
                            Batalkan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>

</body>
</html>