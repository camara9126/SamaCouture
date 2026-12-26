<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SamaCouture') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">SamaCouture</h1>
            <p class="text-sm text-gray-500 mt-1">Gestion d'atelier de couture</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            @yield('content')
        </div>
    </div>
</body>
</html>