@extends('layouts.app')

@section('title', 'Paiement de l\'abonnement')
@section('header', 'Abonnement')

@section('content')
    @php use App\Support\Money; @endphp

    <div class="max-w-lg">
        @if ($subscription)
            @php
                $pendingRequest = $subscription->requests()
                    ->where('status', 'pending')
                    ->where('grace_ends_at', '>', now())
                    ->latest()
                    ->first();
            @endphp

            <!-- Plan actuel et Info Abonnement -->
            @if ($subscription->isPaymentDue())
                <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
                    <p class="text-xs text-gray-500 uppercase">Plan actuel</p>
                    <p class="mt-1 text-lg font-bold text-gray-900">{{ $subscription->plan->name }}</p>
                    <p class="text-sm text-gray-600">
                        {{ Money::xof($subscription->plan->price_monthly) }} / mois
                    </p>
                    <p class="mt-2 text-xs text-gray-500">
                        Période en cours : {{ $subscription->starts_at->format('d/m/Y') }}
                        → {{ $subscription->ends_at->format('d/m/Y') }}
                    </p>
                    @if ($subscription->isPaymentDue())
                        <p class="mt-2 text-sm text-red-600 font-medium">
                            Paiement dû depuis le {{ $subscription->next_payment_at->format('d/m/Y') }}.
                        </p>
                    @endif
                </div>
                
            @endif


            @if ($pendingRequest)
                <!-- Validation en attente -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4">
                    <p class="text-sm font-semibold text-yellow-900">
                        Demande en attente de validation
                    </p>
                    <p class="text-xs text-yellow-700 mt-1">
                        Votre demande de {{ \App\Support\Money::xof($pendingRequest->amount) }}
                        a été envoyée le {{ $pendingRequest->created_at->format('d/m/Y à H:i') }}.
                        Vous pouvez continuer à travailler jusqu'au
                        <strong>{{ $pendingRequest->grace_ends_at->format('d/m/Y à H:i') }}</strong>
                        en attendant la validation par un administrateur.
                    </p>
                </div>
            @else
                <!-- Demande en attente -->
                <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 mb-4">
                    <p class="text-sm font-semibold text-indigo-900 mb-2">Payer votre abonnement</p>
                    <p class="text-xs text-indigo-700 mb-3">
                        Cliquez sur le lien ci-dessous pour payer {{ \App\Support\Money::xof($subscription->plan->price_monthly) }}.
                        Une fois le paiement effectué, revenez soumettre votre demande de validation.
                    </p>
                    <a href="https://link.saspay.me/x87jokn5hbe" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-2 bg-indigo-600 text-white rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-indigo-700">
                        Payer maintenant
                    </a>
                </div>

                {{-- Formulaire de demande --}}
                <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
                    <form method="POST" action="{{ route('subscription.request') }}" enctype="multipart/form-data">
                        @csrf
                        {{-- montant, méthode, référence, preuve --}}
                        <div class="bg-white rounded-xl border border-gray-200 p-4 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Montant (FCFA) *</label>
                                <input type="number" readOnly name="amount" required min="1" step="1"
                                    value="{{ old('amount', $subscription->plan->price_monthly) }}"
                                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Moyen de paiement *</label>
                                <select name="method" required
                                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="espece">Espèces</option>
                                    <option value="wave">Wave</option>
                                    <option value="orange_money">Orange Money</option>
                                    <option value="carte">Carte</option>
                                    <option value="virement">Virement</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Reference *</label>
                                <input type="text" name="reference" required
                                    value="{{ old('reference') }}"
                                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <!-- <div>
                                <label class="block text-sm font-medium text-gray-700">Date du paiement *</label>
                                <input type="date" name="paid_at" 
                                    value="{{ old('paid_at', now()->format('Y-m-d')) }}"
                                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div> -->

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Image Translation (optionnel)</label>
                                <input type="file" name="preuve" value="{{ old('preuve') }}"
                                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>
                        <button type="submit"
                                class="w-full bg-indigo-600 text-white rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-indigo-700">
                                Envoyer ma demande
                        </button>
                    </form>
                </div>
            @endif
        @else
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center text-sm text-gray-500">
                Aucun abonnement actif. Configurez d'abord votre entreprise.
            </div>
        @endif

    </div>
@endsection