<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartCouture') — {{ config('app.name', 'SmartCouture') }}</title>

    {{-- Tailwind via Vite (Breeze) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Police --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen">

    {{-- ===== DESKTOP : sidebar fixe à gauche ===== --}}
    <div class="hidden lg:flex lg:fixed lg:inset-y-0 lg:left-0 lg:w-64 lg:flex-col lg:bg-white lg:border-r lg:border-gray-200">
        @include('layouts.partials.nav-desktop')
    </div>

    {{-- ===== CONTENU ===== --}}
    <div class="lg:pl-64">
        {{-- Header mobile (logo + entreprise) --}}
        <header class="lg:hidden sticky top-0 z-30 bg-white border-b border-gray-200 px-4 h-14 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="font-bold text-lg text-gray-900">
                {{ auth()->user()->company?->name ?? 'SmartCouture' }}
            </a>
            <a href="{{ route('company.edit') }}" class="text-sm text-gray-600 hover:text-gray-900">
                {{ auth()->user()->name }}
            </a>
        </header>

        {{-- Header desktop --}}
        <header class="hidden lg:flex items-center justify-between h-16 px-8 bg-white border-b border-gray-200">
            <h1 class="text-xl font-semibold text-gray-900">@yield('header', 'Tableau de bord')</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 hover:text-gray-900">Déconnexion</button>
                </form>
            </div>
        </header>

        {{-- Messages flash --}}
        @include('layouts.partials.flash')

        {{-- Contenu de la page --}}
        <main class="px-4 lg:px-8 py-4 lg:py-6 pb-24 lg:pb-8">
            @yield('content')
        </main>
    </div>

    {{-- ===== MOBILE : barre de navigation en bas ===== --}}
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-gray-200 safe-area-bottom">
        @include('layouts.partials.nav-mobile')
    </nav>

    @stack('scripts')

</body>
</html>