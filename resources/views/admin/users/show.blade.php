@extends('layouts.app')

@section('title', $user->name)
@section('header', $user->name)

@section('content')
    @php use App\Support\Money; @endphp

    <div class="max-w-2xl space-y-4">

        <!-- Changer le lien d'un abonnement -->
        @php $sub = $user->company?->activeSubscription; @endphp
        @if ($sub)
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-center justify-between mb-2">
                    <form method="POST" action="{{ route('admin.subscriptions.update-link', $sub) }}" class="mt-3">
                        @csrf
                        @method('PUT')
                        <label class="block text-xs font-medium text-gray-600">Lien de paiement</label>
                        <input type="url" name="payment_link" value="{{ $sub->payment_link }}"
                            placeholder="https://pay.saspay.com/..."
                            class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm">
                        <button type="submit"
                                class="mt-1 text-xs bg-indigo-600 text-white rounded-lg px-2 py-1 hover:bg-indigo-700">
                            Mettre à jour le lien
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- ===== Infos utilisateur ===== --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <h2 class="text-sm font-semibold text-gray-900 mb-2">Utilisateur</h2>
            <p class="text-sm text-gray-900">{{ $user->name }}</p>
            <p class="text-xs text-gray-500">{{ $user->email }}</p>
            <p class="text-xs text-gray-500 mt-1">
                Inscrit le {{ $user->created_at->format('d/m/Y') }}
            </p>
        </div>

        {{-- ===== Entreprise ===== --}}
        @if ($user->company)
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <h2 class="text-sm font-semibold text-gray-900 mb-2">Entreprise</h2>
                <p class="text-sm text-gray-900">{{ $user->company->name }}</p>
                <p class="text-xs text-gray-500">{{ $user->company->phone }}</p>
                @if ($user->company->address)
                    <p class="text-xs text-gray-500">{{ $user->company->address }}</p>
                @endif
            </div>
        @else
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-sm text-gray-500">
                Aucune entreprise configurée.
            </div>
        @endif

        {{-- ===== Abonnement ===== --}}
        @php $sub = $user->company?->activeSubscription; @endphp

        @if ($sub)

            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-sm font-semibold text-gray-900">Abonnement</h2>
                    <span class="text-xs font-medium px-2 py-1 rounded-full
                        {{ $sub->isPaymentDue() ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                        {{ $sub->isPaymentDue() ? 'Paiement dû' : 'Actif' }}
                    </span>
                </div>
                <p class="text-sm text-gray-900">{{ $sub->plan->name }} — {{ Money::xof($sub->plan->price_monthly) }} / mois</p>
                <p class="text-xs text-gray-500 mt-1">
                    Période : {{ $sub->starts_at->format('d/m/Y') }} → {{ $sub->ends_at->format('d/m/Y') }}
                </p>
                <p class="text-xs text-gray-500">
                    Prochain paiement : {{ $sub->next_payment_at->format('d/m/Y') }}
                </p>

                {{-- Paiements --}}
                @if ($sub->payments->isNotEmpty())
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-xs font-medium text-gray-600 mb-2">Paiements</p>
                        <ul class="space-y-1">
                            @foreach ($sub->payments as $payment)
                                <li class="flex justify-between text-xs">
                                    <span class="text-gray-500">
                                        {{ $payment->paid_at->format('d/m/Y') }} · {{ $payment->method->label() }}
                                    </span>
                                    <span class="font-medium text-gray-900">{{ Money::xof($payment->amount) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Demandes --}}
                @if ($sub->requests->isNotEmpty())
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-xs font-medium text-gray-600 mb-2">Demandes</p>
                        <ul class="space-y-1">
                            @foreach ($sub->requests as $req)
                                <li class="flex justify-between text-xs">
                                    <a href="{{ route('admin.subscriptions.show', $req) }}"
                                       class="text-indigo-600 hover:underline">
                                        {{ $req->created_at->format('d/m/Y') }} — {{ Money::xof($req->amount) }}
                                    </a>
                                    <span class="font-medium
                                        {{ $req->status === 'pending' ? 'text-orange-600' : '' }}
                                        {{ $req->status === 'approved' ? 'text-green-600' : '' }}
                                        {{ $req->status === 'rejected' ? 'text-red-600' : '' }}">
                                        {{ $req->status }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    
                @endif

            </div>
        @else
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-sm text-gray-500">
                Aucun abonnement actif.
            </div>
        @endif

        <a href="{{ route('admin.users.index') }}"
           class="text-sm text-gray-600 hover:text-gray-900">← Retour aux utilisateurs</a>
    </div>
@endsection