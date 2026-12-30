<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aktivitas</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-pink-300 text-gray-800 min-h-screen">

    @include('layouts.header')

    <section id="aktivitas" class="pt-28 pb-36 flex" style="min-height: 120vh; background-color: rgba(236, 72, 153, 0.2);">
    <div class="container mx-auto max-w-6xl px-4" style="transform: translateY(3rem);">
        
        <div class="max-w-xl mx-auto text-center mb-16">
            <h4 class="font-semibold text-lg" style="color: #eb469e; margin-bottom: 0.5rem;">Aktivitas</h4>
            <h2 class="font-bold text-slate-900 mb-4 text-3xl sm:text-4xl lg:text-5xl">Hasil Karya Saya</h2>
            <p class="text-base text-slate-500">Berikut adalah beberapa proyek yang telah saya kerjakan, mencerminkan kemampuan dan kreativitas saya dalam bidang web development dan desain.</p>
        </div>

    
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-10">

            
            <div class="rounded-xl overflow-hidden shadow-lg bg-white p-4 sm:p-5 flex flex-col items-center text-center">
                <
                <div class="w-28 sm:w-32 aspect-9/16 overflow-hidden rounded-lg bg-gray-100 mb-4 shadow-sm">
                    <img class="w-full h-full object-cover" src="{{ asset('img/portofolio1.png') }}" alt="Portofolio 1">
                </div>
               
                <div class="w-full">
                    <div class="font-bold text-xl mb-2 text-slate-900">Aplikasi</div>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Aplikasi berbasis web untuk mendukung proses pembelajaran secara interaktif.
                    </p>
                </div>
            </div>

            
            <div class="rounded-xl overflow-hidden shadow-lg bg-white p-4 sm:p-5 flex flex-col items-center text-center">
                
                <div class="w-28 sm:w-32 aspect-square overflow-hidden rounded-lg bg-gray-100 mb-4 shadow-sm">
                    <img class="w-full h-full object-cover" src="{{ asset('img/portofolio2.png') }}" alt="Portofolio 2">
                </div>
                
                <div class="w-full">
                    <div class="font-bold text-xl mb-2 text-slate-900">Figma Project</div>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Figma project adalah sebuah proyek yang bertujuan untuk mengembangkan aplikasi berbasis web dan menggunakan figma.
                    </p>
                </div>
            </div>

            
            <div class="rounded-xl overflow-hidden shadow-lg bg-white p-4 sm:p-5 flex flex-col items-center text-center">
                
                <div class="w-28 sm:w-32 aspect-9/16 overflow-hidden rounded-lg bg-gray-100 mb-4 shadow-sm">
                    <img class="w-full h-full object-cover" src="{{ asset('img/portofolio3.png') }}" alt="Portofolio 3">
                </div>
               
                <div class="w-full">
                    <div class="font-bold text-xl mb-2 text-slate-900">Dashboard SIAKAD</div>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        SIAKAD adalah sistem akademik berbasis web yang dirancang untuk mempermudah pengelolaan data perguruan tinggi dalam satu sistem.
                    </p>
                </div>
            </div>

            
            <div class="rounded-xl overflow-hidden shadow-lg bg-white p-4 sm:p-5 flex flex-col items-center text-center">
                
                <div class="w-28 sm:w-32 aspect-square overflow-hidden rounded-lg bg-gray-100 mb-4 shadow-sm">
                    <img class="w-full h-full object-cover" src="{{ asset('img/portofolio4.png') }}" alt="Portofolio 4">
                </div>
                
                <div class="w-full">
                    <div class="font-bold text-xl mb-2 text-slate-900">Database Project</div>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Database project adalah sebuah proyek yang bertujuan untuk mengembangkan aplikasi berbasis web dan menggunakan database.
                    </p>
                </div>
            </div>

        </div>
    </div>
    </section>

</body>
</html>