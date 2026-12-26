@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('header', 'Tableau de bord')

@section('content')
    @php
        use App\Support\Money;
    @endphp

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

    {{-- ===== Cartes stats ===== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-4 mb-6">
        {{-- Revenus --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 uppercase">Revenus</span>
                <x-icon name="cash" class="w-4 h-4 text-green-500" />
            </div>
            <p class="mt-2 text-lg lg:text-xl font-bold text-gray-900">
                {{ Money::xof($summary['revenue']) }}
            </p>
        </div>

        {{-- Dépenses --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 uppercase">Dépenses</span>
                <x-icon name="receipt" class="w-4 h-4 text-red-500" />
            </div>
            <p class="mt-2 text-lg lg:text-xl font-bold text-gray-900">
                {{ Money::xof($summary['expenses']) }}
            </p>
        </div>

        {{-- Net --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 uppercase">Reste</span>
                <x-icon name="check" class="w-4 h-4 text-indigo-500" />
            </div>
            <p class="mt-2 text-lg lg:text-xl font-bold {{ $summary['net'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ Money::xof($summary['net']) }}
            </p>
        </div>

        {{-- Commandes --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 uppercase">Commandes</span>
                <x-icon name="scissors" class="w-4 h-4 text-gray-500" />
            </div>
            <p class="mt-2 text-lg lg:text-xl font-bold text-gray-900">
                {{ $summary['orders_count'] }}
            </p>
        </div>
    </div>

    {{-- ===== Alerte retards ===== --}}
    @if ($summary['late_orders'] > 0)
        <a href="{{ route('orders.index', ['status' => 'en_couture']) }}"
           class="block mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 flex items-center gap-3">
            <x-icon name="exclamation" class="w-5 h-5 text-red-600 shrink-0" />
            <div class="text-sm text-red-800">
                <strong>{{ $summary['late_orders'] }}</strong>
                commande(s) en retard de livraison.
                <span class="underline">Voir les commandes</span>
            </div>
        </a>
    @endif

    {{-- ===== Raccourcis mobiles ===== --}}
    <div class="lg:hidden grid grid-cols-2 gap-3 mb-6">
        <a href="{{ route('orders.create') }}"
           class="bg-indigo-600 text-white rounded-xl px-4 py-4 flex items-center gap-3 active:bg-indigo-700">
            <x-icon name="scissors" class="w-5 h-5" />
            <span class="text-sm font-semibold">Nouvelle commande</span>
        </a>
        <a href="{{ route('quick-measure.create') }}"
            class="bg-yellow-600 text-white rounded-xl px-4 py-4 flex items-center gap-3 active:bg-yellow-700">
            <x-icon name="scissors" class="w-5 h-5" />
            <span class="text-sm font-semibold">Prendre les mesures</span>
        </a>
        <a href="{{ route('clients.create') }}"
           class="bg-white border border-gray-200 text-gray-800 rounded-xl px-4 py-4 flex items-center gap-3 active:bg-gray-50">
            <x-icon name="users" class="w-5 h-5" />
            <span class="text-sm font-semibold">Nouveau client</span>
        </a>
        <a href="{{ route('payments.create') }}"
           class="bg-white border border-gray-200 text-gray-800 rounded-xl px-4 py-4 flex items-center gap-3 active:bg-gray-50">
            <x-icon name="cash" class="w-5 h-5" />
            <span class="text-sm font-semibold">Paiement</span>
        </a>
        <!-- <a href="{{ route('debts.index') }}"
           class="bg-white border border-gray-200 text-gray-800 rounded-xl px-4 py-4 flex items-center gap-3 active:bg-gray-50">
            <x-icon name="exclamation" class="w-5 h-5" />
            <span class="text-sm font-semibold">Dettes</span>
        </a> -->
    </div>

    {{-- ===== Raccourcis desktop ===== --}}
    <div class="hidden lg:flex gap-3 mb-6">
        <a href="{{ route('orders.create') }}"
           class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
            + Nouvelle commande
        </a>
        <a href="{{ route('clients.create') }}"
           class="bg-white border border-gray-200 text-gray-800 rounded-lg px-4 py-2 text-sm font-medium hover:bg-gray-50">
            + Nouveau client
        </a>
        <a href="{{ route('payments.create') }}"
           class="bg-white border border-gray-200 text-gray-800 rounded-lg px-4 py-2 text-sm font-medium hover:bg-gray-50">
            + Paiement
        </a>
    </div>

    {{-- ===== Dernières commandes ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-900">Dernières commandes</h2>
            <a href="{{ route('orders.index') }}" class="text-xs text-indigo-600 hover:underline">Tout voir</a>
        </div>

        @php
            $recentOrders = \App\Models\Order::forUser(auth()->id())
                ->with('client')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
        @endphp

        @if ($recentOrders->isEmpty())
            <div class="px-4 py-8 text-center text-sm text-gray-500">
                Aucune commande pour le moment.
                <a href="{{ route('orders.create') }}" class="text-indigo-600 hover:underline">Créer une commande</a>
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($recentOrders as $order)
                    <li>
                        <a href="{{ route('orders.show', $order) }}"
                           class="flex items-center justify-between px-4 py-3 hover:bg-gray-50">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $order->reference }} — {{ $order->client->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $order->type->label() }} · {{ Money::xof($order->total_amount) }}
                                </p>
                            </div>
                            <span class="ml-3 shrink-0 text-xs font-medium px-2 py-1 rounded-full
                                {{ $order->status->value === 'livre' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $order->status->value === 'termine' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                {{ $order->status->value === 'en_couture' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $order->status->value === 'a_traiter' ? 'bg-gray-100 text-gray-700' : '' }}">
                                {{ $order->status->label() }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection