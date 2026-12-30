<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SamaCouture — Gestion d'atelier de couture</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-900">

    {{-- ===== Header ===== --}}
    <header class="sticky top-0 z-30 bg-white backdrop-blur pb-3 border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="/" class="font-bold text-lg text-gray-900">
                SamaCouture
            </a>
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="bg-indigo-600 text-white rounded-lg px-3 py-1.5 text-sm font-semibold hover:bg-indigo-700">
                        Mon espace
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm text-gray-600 hover:text-gray-900 px-3 py-1.5">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="bg-indigo-600 text-white rounded-lg px-3 py-1.5 text-sm font-semibold hover:bg-indigo-700">
                        Essayer
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ===== Hero avec image de fond ===== --}}
    <section class="relative px-4 pt-12 pb-16 max-w-3xl mx-auto text-center rounded-2xl overflow-hidden mt-4"
            style="background-image: url('{{ asset('images/img_tailleur.jpg') }}'); background-size: cover; background-position: center;">

        {{-- Overlay sombre pour la lisibilité du texte --}}
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/50 to-black/60"></div>

        {{-- Contenu au-dessus de l'overlay --}}
        <div class="relative z-10">
            <h1 class="text-3xl sm:text-4xl font-bold text-white leading-tight">
                Gérez votre atelier de couture<br class="hidden sm:block">
                <span class="text-indigo-300">depuis votre téléphone</span>
            </h1>
            <p class="mt-4 text-base text-gray-100 max-w-xl mx-auto">
                Mesures, commandes, paiements et dettes — tout au même endroit.
                Remplacez votre cahier papier par une application simple et rapide.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('register') }}"
                class="w-full sm:w-auto bg-indigo-600 text-white rounded-xl px-6 py-3 text-sm font-semibold hover:bg-indigo-700">
                    Créer mon compte — 1 mois offert
                </a>
                <a href="{{ route('login') }}"
                class="w-full sm:w-auto bg-white/90 backdrop-blur text-gray-900 rounded-xl px-6 py-3 text-sm font-medium hover:bg-white">
                    J'ai déjà un compte
                </a>
            </div>
            <p class="mt-3 text-xs text-gray-200">
                Abonnement Standard : 3 000 FCFA / mois. Sans engagement.
            </p>
        </div>
    </section>
    <!-- ===== Fonctionnalités ===== --> 
    <section class="px-4 py-12 bg-gray-50">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-2xl font-bold text-gray-900 text-center mb-10">
                Tout ce qu'il faut pour votre atelier
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                {{-- Mesures & clients --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center mb-3">
                        <x-icon name="users" class="w-5 h-5 text-indigo-600" />
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Mesures & clients</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Une fiche par client, des fiches de mesures par vêtement,
                        modifiables à tout moment.
                    </p>
                </div>

                {{-- Commandes --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center mb-3">
                        <x-icon name="scissors" class="w-5 h-5 text-indigo-600" />
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Commandes de couture</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Suivi des commandes en 3 étapes, calendrier des livraisons,
                        liens de suivi pour vos clients.
                    </p>
                </div>

                {{-- Paiements & dettes --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center mb-3">
                        <x-icon name="cash" class="w-5 h-5 text-indigo-600" />
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Paiements & dettes</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Acomptes, soldes, cahier des dettes, rappels WhatsApp
                        et factures PDF avec votre logo.
                    </p>
                </div>

                {{-- Dépenses --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center mb-3">
                        <x-icon name="receipt" class="w-5 h-5 text-indigo-600" />
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Dépenses & revenus</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Suivez les dépenses de l'atelier, vos revenus et ce qu'il vous reste.
                    </p>
                </div>

                {{-- WhatsApp --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center mb-3">
                        <x-icon name="check" class="w-5 h-5 text-indigo-600" />
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Rappels WhatsApp</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Envoyez un rappel de paiement ou un lien de suivi à vos clients
                        en un clic.
                    </p>
                </div>

                {{-- Mobile --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center mb-3">
                        <x-icon name="home" class="w-5 h-5 text-indigo-600" />
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Pensé pour le mobile</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Navigation en bas d'écran, boutons tactiles, tout est à portée de pouce.
                    </p>
                </div>
            </div>
        </div>
    </section>

     <!-- ===== Pour qui =====  -->
    <section class="px-4 py-12">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-3">
                Pour qui ?
            </h2>
            <p class="text-base text-gray-600">
                Tailleurs, couturières, stylistes — seul ou en atelier.
                Sur mesure, boubous, robes, costumes, retouches, prêt-à-porter.
            </p>
        </div>
    </section>

     <!-- ===== Tarif =====  -->
    <section class="px-4 py-12 bg-gray-50">
        <div class="max-w-md mx-auto">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 text-center">
                <p class="text-xs font-semibold text-indigo-600 uppercase">Standard</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">3 000 <span class="text-base font-medium text-gray-500">FCFA / mois</span></p>
                <p class="mt-1 text-sm text-gray-500">1 mois offert à la création</p>

                <ul class="mt-6 space-y-2 text-left text-sm text-gray-600">
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="w-4 h-4 text-green-600 shrink-0" />
                        Clients & mesures illimités
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="w-4 h-4 text-green-600 shrink-0" />
                        Commandes & paiements
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="w-4 h-4 text-green-600 shrink-0" />
                        Dettes & rappels WhatsApp
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="w-4 h-4 text-green-600 shrink-0" />
                        Factures PDF avec logo
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="w-4 h-4 text-green-600 shrink-0" />
                        Dépenses & revenus
                    </li>
                </ul>

                <a href="{{ route('register') }}"
                   class="mt-6 block w-full bg-indigo-600 text-white rounded-xl px-4 py-3 text-sm font-semibold hover:bg-indigo-700">
                    Commencer maintenant
                </a>
            </div>
        </div>
    </section>

    <!-- -- ===== CTA final =====  -->
    <section class="px-4 py-16 text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">
            Prêt à simplifier votre atelier ?
        </h2>
        <p class="text-sm text-gray-600 mb-6">
            Créez votre compte en 2 minutes. Aucune carte requise.
        </p>
        <a href="{{ route('register') }}"
           class="inline-block bg-indigo-600 text-white rounded-xl px-6 py-3 text-sm font-semibold hover:bg-indigo-700">
            Créer mon compte
        </a>
    </section>

    <!-- -- ===== Footer =====  -->
    <footer class="border-t border-gray-200 px-4 py-6 text-center text-xs text-gray-500">
        <p>© {{ date('Y') }} SamaCouture. Tous droits réservés.</p>
        <p class="mt-1">
            <a href="{{ route('login') }}" class="hover:underline">Connexion</a>
            ·
            <a href="{{ route('register') }}" class="hover:underline">Inscription</a>
        </p>
    </footer>

</body>
</html>