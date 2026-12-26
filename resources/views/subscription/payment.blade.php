@extends('layouts.app')

@section('title', 'Paiement de l\'abonnement')
@section('header', 'Abonnement')

@section('content')
    @php use App\Support\Money; @endphp

    <div class="max-w-lg">
        @if ($subscription)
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

            <form method="POST" action="{{ route('subscription.pay') }}">
                @csrf
                <div class="bg-white rounded-xl border border-gray-200 p-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Montant (FCFA) *</label>
                        <input type="number" name="amount" required min="1" step="1"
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
                        <label class="block text-sm font-medium text-gray-700">Date du paiement *</label>
                        <input type="date" name="paid_at" required
                               value="{{ old('paid_at', now()->format('Y-m-d')) }}"
                               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Note (optionnel)</label>
                        <input type="text" name="note" value="{{ old('note') }}"
                               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit"
                            class="w-full bg-indigo-600 text-white rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-indigo-700">
                        Enregistrer le paiement
                    </button>
                </div>
            </form>
        @else
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center text-sm text-gray-500">
                Aucun abonnement actif. Configurez d'abord votre entreprise.
            </div>
        @endif
    </div>
@endsection