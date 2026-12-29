@extends('layouts.app')

@section('title', 'Demande d\'abonnement')
@section('header', 'Demande d\'abonnement')

@section('content')
    @php use App\Support\Money; @endphp

    <div class="max-w-lg space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase">Entreprise</p>
            <p class="text-sm font-semibold text-gray-900">{{ $subscriptionRequest->subscription->company->name }}</p>
            <p class="text-xs text-gray-500">{{ $subscriptionRequest->subscription->company->user->name }}</p>
            <p class="text-xs text-gray-500">{{ $subscriptionRequest->subscription->company->user->email }}</p>
            <p class="text-xs text-gray-500">{{ $subscriptionRequest->subscription->company->phone }}</p>

            <div class="mt-3 pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-500 uppercase">Montant</p>
                <p class="text-sm font-bold text-gray-900">{{ Money::xof($subscriptionRequest->amount) }}</p>
                <p class="text-xs text-gray-500">Moyen : {{ $subscriptionRequest->method }}</p>
                @if ($subscriptionRequest->reference)
                    <p class="text-xs text-gray-500">Référence : {{ $subscriptionRequest->reference }}</p>
                @endif
                @if ($subscriptionRequest->proof_path)
                    <a href="{{ asset('storage/' . $subscriptionRequest->proof_path) }}" target="_blank"
                       class="mt-2 inline-block text-xs text-indigo-600 hover:underline">Voir la preuve</a>
                @endif
            </div>
        </div>

        @if ($subscriptionRequest->status === 'pending')
            <form method="POST" action="{{ route('admin.subscriptions.approve', $subscriptionRequest) }}" class="space-y-3">
                @csrf
                <textarea name="admin_note" rows="2" placeholder="Note (optionnel)"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                <button type="submit"
                        class="w-full bg-green-600 text-white rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-green-700">
                    Valider le paiement
                </button>
            </form>

            <form method="POST" action="{{ route('admin.subscriptions.reject', $subscriptionRequest) }}"
                  onsubmit="return confirm('Rejeter cette demande ?');">
                @csrf
                <button type="submit"
                        class="w-full bg-white border border-red-300 text-red-700 rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-red-50">
                    Rejeter
                </button>
            </form>
        @else
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-sm">
                Statut : <strong>{{ $subscriptionRequest->status }}</strong>
                @if ($subscriptionRequest->admin_note)
                    <p class="mt-1 text-xs text-gray-500">{{ $subscriptionRequest->admin_note }}</p>
                @endif
            </div>
        @endif
    </div>
@endsection