<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Data Diri</title>
        @vite('resources/css/app.css')
</head>
<body style="background-color: #f8b4d9; ">

        @include('layouts.header')

        <div class="container mx-auto mt-10 max-w-2xl px-4">
    <h2 class="mb-10 text-lg font-bold text-center" style="color: #f9f8f9">Data Diri</h2>
    <div class="personal-data rounded-xl bg-white p-6 shadow-md">
        <h3 class="mb-4 text-center text-xl font-semibold">Informasi Pribadi</h3>

        <dl class="space-y-3">
            <div class="flex items-center border-b border-gray-200 pb-2">
                <dt class="w-1/3 font-medium">Date of Birth</dt>
                <dd class="text-gray-500">:</dd>
                <dd class="ml-4 flex-1">02 February 2006</dd>
            </div>

            <div class="flex items-center border-b border-gray-200 pb-2">
                <dt class="w-1/3 font-medium">Height</dt>
                <dd class="text-gray-500">:</dd>
                <dd class="ml-4 flex-1">163 cm</dd>
            </div>

            <div class="flex items-center border-b border-gray-200 pb-2">
                <dt class="w-1/3 font-medium">Weight</dt>
                <dd class="text-gray-500">:</dd>
                <dd class="ml-4 flex-1">55 kg</dd>
            </div>

            <div class="flex items-center border-b border-gray-200 pb-2">
                <dt class="w-1/3 font-medium">Religion</dt>
                <dd class="text-gray-500">:</dd>
                <dd class="ml-4 flex-1">Islam</dd>
            </div>

            <div class="flex items-center border-b border-gray-200 pb-2">
                <dt class="w-1/3 font-medium">Native Place</dt>
                <dd class="text-gray-500">:</dd>
                <dd class="ml-4 flex-1">Wonosobo</dd>
            </div>

            <div class="flex items-center border-b border-gray-200 pb-2">
                <dt class="w-1/3 font-medium">District</dt>
                <dd class="text-gray-500">:</dd>
                <dd class="ml-4 flex-1">Kalianget</dd>
            </div>

            <div class="flex items-center">
                <dt class="w-1/3 font-medium">Hobby</dt>
                <dd class="text-gray-500">:</dd>
                <dd class="ml-4 flex-1">Prompt, Exercise, Watching Movies</dd>
            </div>
        </dl>
    </div>
</div>

</body>
</html>