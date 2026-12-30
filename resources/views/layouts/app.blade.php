<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SamaCouture') — {{ config('app.name', 'SamaCouture') }}</title>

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
            <a href="{{ route('dashboard') }}" class="font-bold text-lg text-indigo-600">
                {{ auth()->user()->company?->name ?? 'SamaCouture' }}
            </a>

            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center gap-1 text-sm text-indigo-600">
                    <span class="max-w-[100px] truncate">{{ strtoupper(substr(auth()->user()->prenom, 0, 1)) }}{{ strtoupper(substr(auth()->user()->nom, 0, 1)) }}</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <div x-show="open" @click.outside="open = false" x-cloak
                    class="absolute top-10 right-0 w-48 bg-white rounded-xl border border-gray-200 shadow-lg py-1 z-50">
                   @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm text-indigo-700 hover:bg-indigo-50">
                            <x-icon name="cog" class="w-4 h-4" />
                            Espace admin
                        </a>
                    @endif
                    <a href="{{ route('company.edit') }}"
                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                        <x-icon name="cog" class="w-4 h-4" />
                        Mon entreprise
                    </a>
                    <a href="{{ route('assistance.index') }}"
                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                        <x-icon name="cog" class="w-4 h-4" />
                        Assistance
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                            <x-icon name="logout" class="w-4 h-4" />
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Header desktop --}}
        <header class="hidden lg:flex items-center justify-between h-16 px-8 bg-white border-b border-gray-200">
            <h1 class="text-xl font-semibold text-gray-900">@yield('header', 'Tableau de bord')</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                <!-- <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 hover:text-gray-900">Déconnexion</button>
                </form> -->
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