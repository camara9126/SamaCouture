@extends('layouts.app')

@section('title', 'Paiements')
@section('header', 'Paiements')

@section('content')
    @php use App\Support\Money; @endphp

    {{-- Recherche + bouton nouveau --}}
    <div class="flex items-center gap-3 mb-4">
        <form method="GET" action="{{ route('payments.index') }}" class="flex-1">
            <input type="search" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher (client, référence)..."
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </form>
        <a href="{{ route('payments.create') }}"
           class="hidden lg:inline-flex items-center gap-2 bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
            + Nouveau paiement
        </a>
    </div>

    {{-- Liste --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if ($payments->isEmpty())
            <div class="px-4 py-10 text-center text-sm text-gray-500">
                Aucun paiement enregistré.
                <a href="{{ route('payments.create') }}" class="text-indigo-600 hover:underline">Enregistrer un paiement</a>
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($payments as $payment)
                    <li class="px-4 py-3">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ Money::xof($payment->amount) }}
                                </p>
                                <p class="text-xs text-gray-500 truncate">
                                    <a href="{{ route('clients.show', $payment->client) }}"
                                       class="text-indigo-600 hover:underline">
                                        {{ $payment->client->name }}
                                    </a>
                                    · {{ $payment->method->label() }} · {{ $payment->type->label() }}
                                    @if ($payment->order)
                                        · {{ $payment->order->reference }}
                                    @endif
                                </p>
                            </div>
                            <div class="ml-3 shrink-0 text-right">
                                <p class="text-xs text-gray-500">{{ $payment->paid_at->format('d/m/Y') }}</p>
                                <a href="{{ route('payments.edit', $payment) }}"
                                   class="text-xs text-indigo-600 hover:underline">Modifier</a>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="mt-4">
        {{ $payments->links() }}
    </div>

    {{-- Bouton flottant mobile --}}
    <a href="{{ route('payments.create') }}"
       class="lg:hidden fixed bottom-20 right-4 z-30 w-14 h-14 rounded-full bg-indigo-600 text-white shadow-lg flex items-center justify-center active:bg-indigo-700">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
    </a>
@endsection