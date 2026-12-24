@extends('layouts.app')

@section('title', 'Commandes')
@section('header', 'Commandes')

@section('content')
    @php use App\Support\Money; @endphp

    {{-- Filtres statut --}}
    <div class="flex gap-2 overflow-x-auto pb-2 mb-3 -mx-4 px-4 lg:mx-0 lg:px-0">
        @php
            $statuses = [
                '' => 'Toutes',
                'a_traiter' => 'À traiter',
                'en_couture' => 'En couture',
                'termine' => 'Terminé',
                'livre' => 'Livré',
            ];
        @endphp
        @foreach ($statuses as $value => $label)
            <a href="{{ route('orders.index', array_filter(['status' => $value, 'search' => request('search')])) }}"
               class="shrink-0 px-3 py-1.5 rounded-full text-xs font-medium border transition
                      {{ request('status', '') === $value
                          ? 'bg-indigo-600 text-white border-indigo-600'
                          : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Recherche + bouton nouveau --}}
    <div class="flex items-center gap-3 mb-4">
        <form method="GET" action="{{ route('orders.index') }}" class="flex-1">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="search" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher (référence, client)..."
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </form>
        <a href="{{ route('orders.create') }}"
           class="hidden lg:inline-flex items-center gap-2 bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
            + Nouvelle commande
        </a>
    </div>

    {{-- Liste --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if ($orders->isEmpty())
            <div class="px-4 py-10 text-center text-sm text-gray-500">
                Aucune commande trouvée.
                <a href="{{ route('orders.create') }}" class="text-indigo-600 hover:underline">Créer une commande</a>
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($orders as $order)
                    <li>
                        <a href="{{ route('orders.show', $order) }}"
                           class="flex items-center justify-between px-4 py-3 hover:bg-gray-50 active:bg-gray-100">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $order->reference }} — {{ $order->client->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $order->type->label() }} · {{ Money::xof($order->total_amount) }}
                                    @if ($order->delivery_date)
                                        · Livraison {{ $order->delivery_date->format('d/m/Y') }}
                                    @endif
                                </p>
                            </div>
                            <div class="ml-3 shrink-0 text-right">
                                <span class="text-xs font-medium px-2 py-1 rounded-full
                                    {{ $order->status->value === 'livre' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $order->status->value === 'termine' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                    {{ $order->status->value === 'en_couture' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $order->status->value === 'a_traiter' ? 'bg-gray-100 text-gray-700' : '' }}">
                                    {{ $order->status->label() }}
                                </span>
                                @if ($order->isLate())
                                    <p class="mt-1 text-xs text-red-600 font-medium">En retard</p>
                                @endif
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>

    {{-- Bouton flottant mobile --}}
    <a href="{{ route('orders.create') }}"
       class="lg:hidden fixed bottom-20 right-4 z-30 w-14 h-14 rounded-full bg-indigo-600 text-white shadow-lg flex items-center justify-center active:bg-indigo-700">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
    </a>
@endsection