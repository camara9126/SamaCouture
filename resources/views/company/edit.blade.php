@extends('layouts.app')

@section('title', 'Mon entreprise')
@section('header', 'Mon entreprise')

@section('content')
    <div class="max-w-lg">
        <x-auth-session-status class="mb-4" :status="session('status')" />
        @php
            $subscription = auth()->user()->company?->activeSubscription;
        @endphp

        <!-- Affichage de l'état de l'abonnement  -->
        @if ($subscription)
            <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 uppercase">Abonnement</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $subscription->plan->name }}</p>
                    </div>
                    <div class="text-right">
                        @if ($subscription->isPaymentDue())
                            <span class="text-xs font-medium text-red-600">Paiement dû</span>
                            <a href="{{ route('subscription.payment') }}" class="block text-xs text-indigo-600 hover:underline">Payer</a>
                        @else
                            <span class="text-xs text-gray-500">
                                Prochain paiement : {{ $subscription->next_payment_at->format('d/m/Y') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Logo actuel --}}
        @if ($company?->logo_path)
            <div class="mb-4">
                <img src="{{ asset('storage/' . $company->logo_path) }}"
                     alt="Logo" class="w-24 h-24 rounded-xl object-cover border border-gray-200">
            </div>
        @endif

        <form method="POST" action="{{ route('company.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl border border-gray-200 p-4 space-y-4">

                {{-- Nom --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nom de l'entreprise *</label>
                    <input type="text" name="name" id="name" required
                           value="{{ old('name', $company->name ?? '') }}"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Téléphone --}}
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone *</label>
                    <input type="tel" name="phone" id="phone" required
                           value="{{ old('phone', $company->phone ?? '') }}"
                           placeholder="+221 77 123 45 67"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Indicatif pays --}}
                <div>
                    <label for="country_code" class="block text-sm font-medium text-gray-700">Indicatif pays *</label>
                    <input type="text" name="country_code" id="country_code" required maxlength="5"
                           value="{{ old('country_code', $company->country_code ?? '221') }}"
                           placeholder="221"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-gray-500">
                        Sans le « + ». Ex : 221 (Sénégal), 225 (Côte d'Ivoire), 237 (Cameroun), 33 (France).
                        Utilisé pour construire les liens WhatsApp.
                    </p>
                    @error('country_code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Adresse --}}
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700">Adresse (optionnel)</label>
                    <textarea name="address" id="address" rows="2"
                              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $company->address ?? '') }}</textarea>
                    @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Logo --}}
                <div>
                    <label for="logo" class="block text-sm font-medium text-gray-700">Logo (optionnel)</label>
                    <input type="file" name="logo" id="logo" accept="image/*"
                           class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-1 text-xs text-gray-500">
                        JPG, PNG ou WebP, max 2 Mo. Téléversez un nouveau logo pour remplacer l'actuel.
                    </p>
                    @error('logo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit"
                        class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
                    Enregistrer
                </button>
                <a href="{{ route('dashboard') }}"
                   class="text-sm text-gray-600 hover:text-gray-900">Annuler</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-gray-200 p-4 mt-4">
            <div class="flex items-center justify-between">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>
@endsection