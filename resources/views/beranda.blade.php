<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100">
    
    @include('layouts.header')

    <!-- Hero Section -->
    <section id="hero" class="pt-24 pb-32" style="min-height: 80vh;">
        <div class="container mx-auto px-4 max-w-6xl">

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 4rem; align-items: center;">
                
                <div class="w-full text-left">
                    <h1 class="text-base font-semibold md:text-xl" style="color: #ec4899 !important;">
                        Hello Everyone, I'm 
                        <span class="block font-bold mt-1" style="color: #0f172a !important;font-size: 48px;">Saharani Habsi</span>
                    </h1>
                    <h2 class="font-medium text-slate-500 text-lg mb-5 lg:text-2xl mt-2">
                        Web Developer & <span class="text-slate-500">Designer</span>
                    </h2>
                    <p class="text-slate-500 mb-10 leading-relaxed">
                        Tidak sekadar membuat website terlihat menarik, tetapi membuat setiap bagian di dalamnya memiliki alasan untuk ada.
                    </p>
                    <a href="mailto:saharani@example.com" style="display: inline-block; margin-top: 1rem; color: #ffffff !important; background-color: #ec4899 !important; text-decoration: none;" class="text-base font-semibold py-2 px-6 rounded-full hover:shadow-lg hover:opacity-80 transition duration-300 ease-in-out">
                        Hubungi Saya
                    </a>
                </div>

                <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start;">
                    
                    <div class="relative flex justify-center items-end" style="width: 320px; height: 380px;">
                        <span class="absolute bottom-0 z-0 left-1/2 -translate-x-1/2" style="width: 400px;">
                            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                                <path fill="#FF0066" d="M43,-74.5C56.2,-66.8,67.7,-56.3,76.2,-43.4C84.7,-30.5,90,-15.3,90,0C90,15.3,84.7,30.5,76.1,43.2C67.6,56,55.8,66.2,42.6,74.7C29.4,83.3,14.7,90.1,-0.5,90.9C-15.6,91.7,-31.3,86.5,-44.7,78.1C-58.1,69.7,-69.4,58.1,-76.4,44.6C-83.4,31,-86.2,15.5,-87,-0.4C-87.7,-16.4,-86.4,-32.8,-79.5,-46.4C-72.5,-60,-59.8,-70.7,-45.6,-77.8C-31.4,-85,-15.7,-88.4,-0.4,-87.7C14.9,-87,29.8,-82.1,43,-74.5Z" transform="translate(100 100) scale(1)" />
                            </svg>
                        </span>
                        <img src="{{ asset('img/saharani.png') }}" 
                             alt="Saharani Habsi" 
                             class="relative z-10 h-auto object-contain mx-auto"
                             style="max-width: 300px;">

                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- End Hero Section -->
    <!--About Section-->
    <section id="about" class="pt-28 pb-36 flex" style="min-height: 80vh; ">
        <div class="container mx-auto max-w-6xl px-4" style="transform: translateY(3rem);">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 4rem; align-items: center;">
                <div class="w-full text-left">
                    <h4 class="font-bold uppercase text-9xl mb-8" style="color: #ec4899;">Tentang Saya</h4>
                    <h2 class="font-bold text-slate-900 text-2xl mb-8 max-w-md">Yuk, belajar web programming!</h2>
                    <p class="text-slate-500 text-base max-w-md mb- leading-relaxed">
                    Saya seorang web developer dan designer yang suka menggabungkan kreativitas dengan teknologi untuk menciptakan website yang menarik, fungsional, dan nyaman digunakan. Bagi saya, setiap elemen punya tujuan, dan setiap ide punya potensi untuk menjadi pengalaman digital yang bermakna.
                    </p>
                </div>
                <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; gap: 1.5rem;">

                    <h3 class="font-bold text-slate-900 text-2xl mb-4">Mari kita bekerja sama!</h3>
                    <p class="text-slate-500 mb-4 leading-relaxed">
                        Jika Anda tertarik untuk bekerja sama atau memiliki proyek yang ingin didiskusikan, jangan ragu untuk menghubungi saya. Saya selalu terbuka untuk peluang baru dan tantangan yang menarik. Mari kita ciptakan sesuatu yang luar biasa bersama!
                    </p>
                    
                    <div class="flex items-center gap-5 mt-2">
                        <!-- Tombol Kontak YouTube -->
                        <a href="http://www.youtube.com/@30saharanihabsi93" target="_blank" class="w-11 h-11 rounded-full flex items-center justify-center border-slate-300 text-slate-300 hover:pink-100 hover:bg-pink-200 hover:text-white ease-in-out transition duration-300">
                            <svg role="img" width="24" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <title>YouTube</title>
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        <!-- Tombol Kontak Instagram -->
                        <a href="https://www.instagram.com/hsahabsi/" target="_blank" class="w-11 h-11 rounded-full flex items-center justify-center border-slate-300 text-slate-300 hover:pink-100 hover:bg-pink-200 hover:text-white ease-in-out transition duration-300">
                            <svg role="img" width="24" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <title>Instagram</title>
                                <path d="M7.0301.084c-1.2768.0602-2.1487.264-2.911.5634-.7888.3075-1.4575.72-2.1228 1.3877-.6652.6677-1.075 1.3368-1.3802 2.127-.2954.7638-.4956 1.6365-.552 2.914-.0564 1.2775-.0689 1.6882-.0626 4.947.0062 3.2586.0206 3.6671.0825 4.9473.061 1.2765.264 2.1482.5635 2.9107.308.7889.72 1.4573 1.388 2.1228.6679.6655 1.3365 1.0743 2.1285 1.38.7632.295 1.6361.4961 2.9134.552 1.2773.056 1.6884.069 4.9462.0627 3.2578-.0062 3.668-.0207 4.9478-.0814 1.28-.0607 2.147-.2652 2.9098-.5633.7889-.3086 1.4578-.72 2.1228-1.3881.665-.6682 1.0745-1.3378 1.3795-2.1284.2957-.7632.4966-1.636.552-2.9124.056-1.2809.0692-1.6898.063-4.948-.0063-3.2583-.021-3.6668-.0817-4.9465-.0607-1.2797-.264-2.1487-.5633-2.9117-.3084-.7889-.72-1.4568-1.3876-2.1228C21.2982 1.33 20.628.9208 19.8378.6165 19.074.321 18.2017.1197 16.9244.0645 15.6471.0093 15.236-.005 11.977.0014 8.718.0076 8.31.0215 7.0301.0839m.1402 21.6932c-1.17-.0509-1.8053-.2453-2.2287-.408-.5606-.216-.96-.4771-1.3819-.895-.422-.4178-.6811-.8186-.9-1.378-.1644-.4234-.3624-1.058-.4171-2.228-.0595-1.2645-.072-1.6442-.079-4.848-.007-3.2037.0053-3.583.0607-4.848.05-1.169.2456-1.805.408-2.2282.216-.5613.4762-.96.895-1.3816.4188-.4217.8184-.6814 1.3783-.9003.423-.1651 1.0575-.3614 2.227-.4171 1.2655-.06 1.6447-.072 4.848-.079 3.2033-.007 3.5835.005 4.8495.0608 1.169.0508 1.8053.2445 2.228.408.5608.216.96.4754 1.3816.895.4217.4194.6816.8176.9005 1.3787.1653.4217.3617 1.056.4169 2.2263.0602 1.2655.0739 1.645.0796 4.848.0058 3.203-.0055 3.5834-.061 4.848-.051 1.17-.245 1.8055-.408 2.2294-.216.5604-.4763.96-.8954 1.3814-.419.4215-.8181.6811-1.3783.9-.4224.1649-1.0577.3617-2.2262.4174-1.2656.0595-1.6448.072-4.8493.079-3.2045.007-3.5825-.006-4.848-.0608M16.953 5.5864A1.44 1.44 0 1 0 18.39 4.144a1.44 1.44 0 0 0-1.437 1.4424M5.8385 12.012c.0067 3.4032 2.7706 6.1557 6.173 6.1493 3.4026-.0065 6.157-2.7701 6.1506-6.1733-.0065-3.4032-2.771-6.1565-6.174-6.1498-3.403.0067-6.156 2.771-6.1496 6.1738M8 12.0077a4 4 0 1 1 4.008 3.9921A3.9996 3.9996 0 0 1 8 12.0077"/>
                            </svg>
                        </a>
                        <!-- Tombol Kontak GitHub -->
                        <a href="https://github.com/saharanii311" target="_blank" class="w-11 h-11 rounded-full flex items-center justify-center border-slate-300 text-slate-300 hover:pink-100 hover:bg-pink-200 hover:text-white ease-in-out transition duration-300">
                            <svg role="img" width="24" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <title>GitHub</title>
                                <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>
                            </svg>
                        </a>
                        <!-- Tombol Kontak LinkedIn -->
                        <a href="https://www.linkedin.com/in/saharani-habsi-88305a312" target="_blank" class="w-11 h-11 rounded-full flex items-center justify-center border-slate-300 text-slate-300 hover:pink-100 hover:bg-pink-200 hover:text-white ease-in-out transition duration-300">
                            <svg role="img" width="24" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <title>LinkedIn</title>
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.049c.476-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 1 1 0-4.124 2.062 2.062 0 0 1 0 4.124zM7.119 20.452H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End About Section-->
    <!--Portofolio Section-->
    <section id="portofolio" class="pt-28 pb-36 flex" style="min-height: 120vh; background-color: rgba(236, 72, 153, 0.2);">
    <div class="container mx-auto max-w-6xl px-4" style="transform: translateY(3rem);">
        
        <div class="max-w-xl mx-auto text-center mb-16">
            <h4 class="font-semibold text-lg" style="color: #eb469e; margin-bottom: 0.5rem;">Portofolio</h4>
            <h2 class="font-bold text-slate-900 mb-4 text-3xl sm:text-4xl lg:text-5xl">Hasil Karya Saya</h2>
            <p class="text-base text-slate-500">Berikut adalah beberapa proyek yang telah saya kerjakan, mencerminkan kemampuan dan kreativitas saya dalam bidang web development dan desain.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-10">

            <div class="rounded-xl overflow-hidden shadow-lg bg-white p-4 sm:p-5 flex flex-col items-center text-center">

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
    <!--End Portofolio Section-->

</body>
</html>

</body>
</html>