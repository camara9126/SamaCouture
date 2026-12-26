@extends('layouts.guest')

@section('title', 'Créer un compte')

@section('content')
    <div class="max-w-lg mx-auto">

        <h1 class="text-xl font-bold text-gray-900 mb-1">Créer un compte</h1>
        <p class="text-sm text-gray-500 mb-6">
            Renseignez vos informations et celles de votre entreprise. Votre abonnement Standard est activé automatiquement avec 1 mois offert.
        </p>

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            {{-- ===== Infos personnelles ===== --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4 space-y-3">
                <h2 class="text-sm font-semibold text-gray-900">Vos informations</h2>

                <div>
                    <label for="prenom" class="block text-sm font-medium text-gray-700">Prenom *</label>
                    <input type="text" name="prenom" id="prenom" required
                           value="{{ old('prenom') }}"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('prenom') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700">Nom *</label>
                    <input type="text" name="nom" id="nom" required
                           value="{{ old('nom') }}"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('nom') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                    <input type="email" name="email" id="email" required
                           value="{{ old('email') }}"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe *</label>
                    <input type="password" name="password" id="password" required
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer le mot de passe *</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            {{-- ===== Infos entreprise ===== --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4 space-y-3">
                <h2 class="text-sm font-semibold text-gray-900">Votre entreprise</h2>

                <div>
                    <label for="company_name" class="block text-sm font-medium text-gray-700">Nom de l'entreprise *</label>
                    <input type="text" name="company_name" id="company_name" required
                           value="{{ old('company_name') }}"
                           placeholder="Ex: Atelier Fatou Couture"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('company_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="company_phone" class="block text-sm font-medium text-gray-700">Téléphone de l'entreprise *</label>
                    <input type="tel" name="company_phone" id="company_phone" required
                           value="{{ old('company_phone') }}"
                           placeholder="+221 77 123 45 67"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('company_phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="company_country_code" class="block text-sm font-medium text-gray-700">Indicatif pays *</label>
                    <input type="text" name="company_country_code" id="company_country_code" required maxlength="5"
                           value="{{ old('company_country_code', '221') }}"
                           placeholder="221"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-gray-500">
                        Sans le « + ». Ex : 221 (Sénégal), 225 (Côte d'Ivoire), 237 (Cameroun), 33 (France).
                    </p>
                    @error('company_country_code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="company_address" class="block text-sm font-medium text-gray-700">Adresse (optionnel)</label>
                    <textarea name="company_address" id="company_address" rows="2"
                              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('company_address') }}</textarea>
                    @error('company_address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="company_logo" class="block text-sm font-medium text-gray-700">Logo (optionnel)</label>
                    <input type="file" name="company_logo" id="company_logo" accept="image/*"
                           class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-1 text-xs text-gray-500">JPG, PNG ou WebP, max 2 Mo.</p>
                    @error('company_logo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- ===== Abonnement ===== --}}
            <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 mb-4">
                <p class="text-sm font-semibold text-indigo-900">Abonnement Standard — 3 000 FCFA / mois</p>
                <p class="mt-1 text-xs text-indigo-700">
                    <strong>1 mois offert</strong> à la création de votre compte.
                    Le premier paiement sera dû à partir du 2ᵉ mois.
                </p>
            </div>

            {{-- Actions --}}
            <div class="flex flex-col gap-3">
                <button type="submit"
                        class="w-full bg-indigo-600 text-white rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-indigo-700">
                    Créer mon compte
                </button>
                <p class="text-center text-sm text-gray-500">
                    Déjà un compte ?
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Se connecter</a>
                </p>
            </div>
        </form>
    </div>
@endsection