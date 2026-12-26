<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page introuvable — {{ config('app.name', 'SamaCouture') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md text-center">

        {{-- Illustration / numéro --}}
        <div class="mb-6">
            <p class="text-7xl font-bold text-indigo-600">404</p>
        </div>

        {{-- Message --}}
        <h1 class="text-xl font-bold text-gray-900 mb-2">
            Page introuvable
        </h1>
        <p class="text-sm text-gray-500 mb-6">
            La page que vous cherchez n'existe pas ou a été déplacée.
        </p>

        {{-- Actions --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="w-full sm:w-auto bg-indigo-600 text-white rounded-lg px-5 py-2.5 text-sm font-semibold hover:bg-indigo-700">
                    Retour au tableau de bord
                </a>
            @else
                <a href="{{ url('/') }}"
                   class="w-full sm:w-auto bg-indigo-600 text-white rounded-lg px-5 py-2.5 text-sm font-semibold hover:bg-indigo-700">
                    Retour à l'accueil
                </a>
            @endauth

            <button onclick="history.back()"
                    class="w-full sm:w-auto bg-white border border-gray-300 text-gray-800 rounded-lg px-5 py-2.5 text-sm font-medium hover:bg-gray-50">
                Page précédente
            </button>
        </div>

        {{-- Footer --}}
        <p class="mt-8 text-xs text-gray-400">
            {{ config('app.name', 'SamaCouture') }}
        </p>
    </div>

</body>
</html>