@extends('layouts.app')

@section('title', $client->name)
@section('header', $client->name)

@section('content')
    @php use App\Support\Money; @endphp

    {{-- ===== En-tête client ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-lg font-bold text-gray-900 truncate">{{ $client->name }}</h2>
                <p class="text-sm text-gray-600">{{ $client->phone }}</p>
                @if ($client->email)
                    <p class="text-sm text-gray-500">{{ $client->email }}</p>
                @endif
                @if ($client->notes)
                    <p class="mt-2 text-sm text-gray-600">{{ $client->notes }}</p>
                @endif
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('clients.edit', $client) }}"
                   class="text-sm text-indigo-600 hover:underline">Modifier</a>
                <form method="POST" action="{{ route('clients.destroy', $client) }}"
                      onsubmit="return confirm('Supprimer ce client et toutes ses données ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer</button>
                </form>
            </div>
        </div>

        {{-- Solde --}}
        <div class="mt-4 grid grid-cols-2 gap-3">
            <div class="bg-gray-50 rounded-lg p-3">
                <p class="text-xs text-gray-500 uppercase">Total payé</p>
                <p class="mt-1 text-base font-bold text-gray-900">
                    {{ Money::xof($client->payments->sum('amount')) }}
                </p>
            </div>
            <div class="rounded-lg p-3 {{ $totalDue > 0 ? 'bg-red-50' : 'bg-green-50' }}">
                <p class="text-xs {{ $totalDue > 0 ? 'text-red-600' : 'text-green-600' }} uppercase">Reste dû</p>
                <p class="mt-1 text-base font-bold {{ $totalDue > 0 ? 'text-red-700' : 'text-green-700' }}">
                    {{ Money::xof($totalDue) }}
                </p>
            </div>
        </div>

        {{-- Action WhatsApp dette --}}
        @if ($totalDue > 0)
            <a href="{{ route('clients.whatsapp-debt', $client) }}"
               class="mt-3 inline-flex items-center gap-2 bg-green-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-green-700">
                <x-icon name="cash" class="w-4 h-4" />
                Rappel WhatsApp
            </a>
            <a href="tel:+221{{ $client->phone }}"
               class="mt-3 inline-flex items-center gap-2 bg-yellow-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-yellow-700">
                <x-icon name="telephone" class="w-4 h-4" />
                Appeler
            </a>
        @endif
    </div>

    {{-- ===== Actions rapides ===== --}}
    <div class="grid grid-cols-2 gap-3 mb-4">
        <a href="{{ route('orders.create', ['client_id' => $client->id]) }}"
           class="bg-indigo-600 text-white rounded-xl px-4 py-3 flex items-center gap-2 text-sm font-semibold active:bg-indigo-700">
            <x-icon name="scissors" class="w-4 h-4" />
            Nouvelle commande
        </a>
        <a href="{{ route('payments.create', ['client_id' => $client->id]) }}"
           class="bg-white border border-gray-200 text-gray-800 rounded-xl px-4 py-3 flex items-center gap-2 text-sm font-semibold active:bg-gray-50">
            <x-icon name="cash" class="w-4 h-4" />
            Paiement
        </a>
    </div>

    {{-- ===== Fiches de mesures ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900">Fiches de mesures (Tissus)</h3>
            <a href="{{ route('clients.measurement-sheets.create', $client) }}"
               class="text-xs text-indigo-600 hover:underline">+ Ajouter</a>
        </div>

        @if ($client->measurementSheets->isEmpty())
            <div class="px-4 py-6 text-center text-sm text-gray-500">
                Aucune fiche de mesures.
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($client->measurementSheets as $sheet)
                    <li class="px-4 py-3">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('measurement-sheets.edit', $sheet) }}"
                               class="text-sm font-medium text-gray-900 hover:text-indigo-600">
                               @if( $sheet->imageUrl())
                                    <img src="{{ $sheet->imageUrl() }}" alt="Image de la fiche"
                                        class="w-15 h-10 object-cover rounded-lg border border-gray-200">
                                @endif
                                {{ $sheet->name }}
                            </a>
                            
                            <span class="text-xs text-gray-500">{{ $sheet->items->count() }} mesure(s)</span>
                        </div>
                        @if ($sheet->items->isNotEmpty())
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach ($sheet->items->take(6) as $item)
                                    <span class="text-xs bg-gray-100 text-gray-700 rounded px-2 py-0.5">
                                        {{ $item->label }} : {{ $item->value }} {{ $item->unit }}
                                    </span>
                                @endforeach
                                @if ($sheet->items->count() > 6)
                                    <span class="text-xs text-gray-400">+{{ $sheet->items->count() - 6 }}</span>
                                @endif
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- ===== Commandes ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900">Commandes</h3>
            <a href="{{ route('orders.index', ['search' => $client->name]) }}"
               class="text-xs text-indigo-600 hover:underline">Tout voir</a>
        </div>

        @if ($client->orders->isEmpty())
            <div class="px-4 py-6 text-center text-sm text-gray-500">
                Aucune commande.
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($client->orders as $order)
                    <li>
                        <a href="{{ route('orders.show', $order) }}"
                           class="flex items-center justify-between px-4 py-3 hover:bg-gray-50">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900">{{ $order->reference }}</p>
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

    {{-- ===== Paiements ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900">Paiements</h3>
            <a href="{{ route('payments.create', ['client_id' => $client->id]) }}"
               class="text-xs text-indigo-600 hover:underline">+ Ajouter</a>
        </div>

        @if ($client->payments->isEmpty())
            <div class="px-4 py-6 text-center text-sm text-gray-500">
                Aucun paiement.
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($client->payments as $payment)
                    <li class="flex items-center justify-between px-4 py-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900">
                                {{ Money::xof($payment->amount) }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $payment->method->label() }} · {{ $payment->type->label() }}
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
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection