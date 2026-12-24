@extends('layouts.app')

@section('title', $order->reference)
@section('header', $order->reference)

@section('content')
    @php use App\Support\Money; @endphp

    {{-- ===== En-tête ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-lg font-bold text-gray-900">{{ $order->reference }}</h2>
                <a href="{{ route('clients.show', $order->client) }}"
                   class="text-sm text-indigo-600 hover:underline">
                    {{ $order->client->name }}
                </a>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $order->type->label() }} · Créée le {{ $order->created_at->format('d/m/Y') }}
                </p>
                @if ($order->delivery_date)
                    <p class="text-xs {{ $order->isLate() ? 'text-red-600 font-medium' : 'text-gray-500' }}">
                        Livraison prévue : {{ $order->delivery_date->format('d/m/Y') }}
                        @if ($order->isLate()) — En retard @endif
                    </p>
                @endif
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('orders.edit', $order) }}"
                   class="text-sm text-indigo-600 hover:underline">Modifier</a>
                <form method="POST" action="{{ route('orders.destroy', $order) }}"
                      onsubmit="return confirm('Supprimer cette commande ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer</button>
                </form>
            </div>
        </div>

        {{-- Statut (modifiable) --}}
        <form method="POST" action="{{ route('orders.status', $order) }}" class="mt-4">
            @csrf
            @method('PATCH')
            <label class="block text-xs font-medium text-gray-600 mb-1">Statut</label>
            <div class="flex items-center gap-2">
                <select name="status"
                        class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="a_traiter" @selected($order->status->value === 'a_traiter')>À traiter</option>
                    <option value="en_couture" @selected($order->status->value === 'en_couture')>En couture</option>
                    <option value="termine" @selected($order->status->value === 'termine')>Terminé</option>
                    <option value="livre" @selected($order->status->value === 'livre')>Livré</option>
                </select>
                <button type="submit"
                        class="bg-indigo-600 text-white rounded-lg px-3 py-2 text-sm font-semibold hover:bg-indigo-700">
                    Changer
                </button>
            </div>
        </form>
    </div>

    {{-- ===== Montants ===== --}}
    <div class="grid grid-cols-3 gap-3 mb-4">
        <div class="bg-white rounded-xl border border-gray-200 p-3">
            <p class="text-xs text-gray-500 uppercase">Total</p>
            <p class="mt-1 text-base font-bold text-gray-900">{{ Money::xof($order->total_amount) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-3">
            <p class="text-xs text-gray-500 uppercase">Payé</p>
            <p class="mt-1 text-base font-bold text-green-600">{{ Money::xof($order->paid_amount) }}</p>
        </div>
        <div class="rounded-xl border p-3 {{ $order->remainingAmount() > 0 ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200' }}">
            <p class="text-xs uppercase {{ $order->remainingAmount() > 0 ? 'text-red-600' : 'text-green-600' }}">Reste</p>
            <p class="mt-1 text-base font-bold {{ $order->remainingAmount() > 0 ? 'text-red-700' : 'text-green-700' }}">
                {{ Money::xof($order->remainingAmount()) }}
            </p>
        </div>
    </div>

    {{-- ===== Actions ===== --}}
    <div class="flex flex-wrap gap-2 mb-4">
        @if ($order->remainingAmount() > 0)
            <a href="{{ route('payments.create', ['client_id' => $order->client_id, 'order_id' => $order->id]) }}"
               class="inline-flex items-center gap-2 bg-indigo-600 text-white rounded-lg px-3 py-2 text-sm font-semibold hover:bg-indigo-700">
                <x-icon name="cash" class="w-4 h-4" />
                Ajouter un paiement
            </a>
        @endif

        <a href="{{ route('orders.invoice', $order) }}" target="_blank"
           class="inline-flex items-center gap-2 bg-white border border-gray-300 text-gray-800 rounded-lg px-3 py-2 text-sm font-medium hover:bg-gray-50">
            <x-icon name="receipt" class="w-4 h-4" />
            Facture PDF
        </a>

        <a href="{{ route('orders.whatsapp-tracking', $order) }}"
           class="inline-flex items-center gap-2 bg-green-600 text-white rounded-lg px-3 py-2 text-sm font-semibold hover:bg-green-700">
            <x-icon name="check" class="w-4 h-4" />
            Lien de suivi WhatsApp
        </a>
    </div>

    {{-- ===== Articles ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
        <div class="px-4 py-3 border-b border-gray-200">
            <h3 class="text-sm font-semibold text-gray-900">Articles</h3>
        </div>
        <ul class="divide-y divide-gray-100">
            @foreach ($order->items as $item)
                <li class="px-4 py-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $item->description }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $item->quantity }} × {{ Money::xof($item->unit_price) }}
                                @if ($item->measurementSheet)
                                    · Fiche : {{ $item->measurementSheet->name }}
                                @endif
                            </p>
                        </div>
                        
                        <p class="text-sm font-semibold text-gray-900 shrink-0">
                            {{ Money::xof($item->total) }}
                        </p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- ===== Paiements ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900">Paiements ({{ $order->payments->count() }})</h3>
            <a href="{{ route('payments.create', ['client_id' => $order->client_id, 'order_id' => $order->id]) }}"
               class="text-xs text-indigo-600 hover:underline">+ Ajouter</a>
        </div>

        @if ($order->payments->isEmpty())
            <div class="px-4 py-6 text-center text-sm text-gray-500">Aucun paiement.</div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($order->payments as $payment)
                    <li class="flex items-center justify-between px-4 py-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ Money::xof($payment->amount) }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $payment->method->label() }} · {{ $payment->type->label() }}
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

    {{-- ===== Notes ===== --}}
    @if ($order->notes)
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <h3 class="text-sm font-semibold text-gray-900 mb-2">Notes</h3>
            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $order->notes }}</p>
        </div>
    @endif
@endsection