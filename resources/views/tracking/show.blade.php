<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suivi de commande — {{ $order->reference }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen">

    @php use App\Support\Money; @endphp

    <div class="max-w-lg mx-auto px-4 py-6">

        {{-- En-tête entreprise --}}
        <div class="text-center mb-6">
            @if ($order->user->company?->logo_path)
                <img src="{{ asset('storage/' . $order->user->company->logo_path) }}"
                     alt="Logo" class="w-16 h-16 rounded-lg object-cover mx-auto mb-2">
            @endif
            <h1 class="text-lg font-bold text-gray-900">
                {{ $order->user->company?->name ?? 'SmartCouture' }}
            </h1>
            <p class="text-xs text-gray-500">Suivi de commande</p>
        </div>

        {{-- Carte commande --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-sm font-bold text-gray-900">{{ $order->reference }}</p>
                    <p class="text-xs text-gray-500">
                        {{ $order->client->name }} · {{ $order->type->label() }}
                    </p>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full
                    {{ $order->status->value === 'livre' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $order->status->value === 'termine' ? 'bg-indigo-100 text-indigo-700' : '' }}
                    {{ $order->status->value === 'en_couture' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $order->status->value === 'a_traiter' ? 'bg-gray-100 text-gray-700' : '' }}">
                    {{ $order->status->label() }}
                </span>
            </div>

            {{-- Barre de progression --}}
            @php
                $steps = ['a_traiter', 'en_couture', 'termine', 'livre'];
                $currentIndex = array_search($order->status->value, $steps);
            @endphp
            <div class="flex items-center gap-1 mt-3">
                @foreach ($steps as $i => $step)
                    <div class="flex-1 h-1.5 rounded-full {{ $i <= $currentIndex ? 'bg-indigo-600' : 'bg-gray-200' }}"></div>
                @endforeach
            </div>
            <div class="flex justify-between mt-1 text-[10px] text-gray-500">
                <span>À traiter</span>
                <span>En couture</span>
                <span>Terminé</span>
                <span>Livré</span>
            </div>

            @if ($order->delivery_date)
                <p class="mt-3 text-xs {{ $order->isLate() ? 'text-red-600 font-medium' : 'text-gray-500' }}">
                    Livraison prévue : {{ $order->delivery_date->format('d/m/Y') }}
                    @if ($order->isLate()) — En retard @endif
                </p>
            @endif
        </div>

        {{-- Articles --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
            <div class="px-4 py-3 border-b border-gray-200">
                <h2 class="text-sm font-semibold text-gray-900">Articles</h2>
            </div>
            <ul class="divide-y divide-gray-100">
                @foreach ($order->items as $item)
                    <li class="px-4 py-3 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $item->description }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $item->quantity }} × {{ Money::xof($item->unit_price) }}
                            </p>
                        </div>
                        <p class="text-sm font-semibold text-gray-900 shrink-0">
                            {{ Money::xof($item->total) }}
                        </p>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Montants --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-600">Total</span>
                <span class="font-semibold text-gray-900">{{ Money::xof($order->total_amount) }}</span>
            </div>
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-600">Déjà payé</span>
                <span class="font-semibold text-green-600">{{ Money::xof($order->paid_amount) }}</span>
            </div>
            <div class="flex justify-between text-sm pt-2 border-t border-gray-100">
                <span class="font-medium text-gray-700">Reste à payer</span>
                <span class="font-bold {{ $order->remainingAmount() > 0 ? 'text-red-700' : 'text-green-700' }}">
                    {{ Money::xof($order->remainingAmount()) }}
                </span>
            </div>
        </div>

        <p class="text-center text-xs text-gray-400">
            © {{ date('Y') }} {{ $order->user->company?->name ?? 'SmartCouture' }}
        </p>
    </div>
</body>
</html>