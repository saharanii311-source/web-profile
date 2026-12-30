<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Web - {{ config('app.name', 'Laravel') }}</title>

   
    @vite('resources/css/app.css')

    <style>
        .navbar-menu a:hover { color: #2563eb; }
    </style>
</head>
<body>

    <header class="bg-transparent relative w-full z-50 mb-64">
    <nav class="relative max-w-6xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
        <a class="flex items-center gap-3 text-gray-900 text-xl font-semibold no-underline" href="{{ url('/') }}" aria-label="Laravel">
            <svg class="w-9 h-9" viewBox="0 0 64 64" role="img" aria-label="Logo Laravel" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 14.5 24 8l14 6.5v16L24 37l-14-6.5v-16Z" stroke="currentColor" stroke-width="3"/>
                <path d="m24 8 14 6.5-14 6.6-14-6.6L24 8Zm0 13.1V37m14-22.5v16L24 37" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/>
                <path d="M38 22.5 52 16v16l-14 6.5v-16Z" fill="currentColor" fill-opacity=".18" stroke="currentColor" stroke-width="3"/>
            </svg>
            <span>{{ config('app.name', 'Laravel') }}</span>
        </a>

        <ul id="main-menu" class="ml-auto flex items-center gap-6 list-none m-0 p-0 text-gray-700">
            <li><a href="{{ route('beranda') }}" class="hover:text-blue-600 ">Beranda</a></li>
            <li><a href="{{ route('datadiri') }}" class="hover:text-blue-600 ">Data Diri</a></li>
            <li><a href="{{ route('aktivitas') }}" class="hover:text-blue-600 ">Aktivitas</a></li>
            <li><a href="{{ route('kontak') }}" class="hover:text-blue-600 ">Kontak</a></li>
        </ul>
    </nav>
	</header>

</body>
</html>
