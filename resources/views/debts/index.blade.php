@extends('layouts.app')

@section('title', 'Dettes')
@section('header', 'Cahier des dettes')

@section('content')
    @php use App\Support\Money; @endphp

    {{-- ===== Total dettes ===== --}}
    @php
        $totalDue = $debts->sum('total_due');
    @endphp
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
        <p class="text-xs text-gray-500 uppercase">Total dû</p>
        <p class="mt-1 text-xl font-bold {{ $totalDue > 0 ? 'text-red-700' : 'text-green-700' }}">
            {{ Money::xof($totalDue) }}
        </p>
        <p class="mt-1 text-xs text-gray-500">
            {{ $debts->count() }} client(s) avec dette
        </p>
    </div>

    {{-- ===== Liste des dettes ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if ($debts->isEmpty())
            <div class="px-4 py-10 text-center text-sm text-gray-500">
                Aucune dette en cours. 🎉
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($debts as $row)
                    @php
                        $client = $row->client;
                        $daysOld = $row->oldest_debt_at
                            ? \Carbon\Carbon::parse($row->oldest_debt_at)->diffInDays(now())
                            : 0;
                    @endphp
                    <li class="px-4 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('clients.show', $client) }}"
                                   class="text-sm font-medium text-gray-900 hover:text-indigo-600">
                                    {{ $client->name }}
                                </a>
                                <p class="text-xs text-gray-500">{{ $client->phone }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $row->orders_count }} commande(s) impayée(s)
                                    @if ($daysOld > 0)
                                        · depuis {{ $daysOld }} jour(s)
                                    @endif
                                </p>
                            </div>
                            <div class="ml-3 shrink-0 text-right">
                                <p class="text-sm font-bold text-red-700">
                                    {{ Money::xof($row->total_due) }}
                                </p>
                                <div class="mt-1 flex items-center justify-end gap-2">
                                    <a href="{{ route('clients.whatsapp-debt', $client) }}"
                                       class="text-xs bg-green-600 text-white rounded-lg px-2 py-1 hover:bg-green-700">
                                        Rappel WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- ===== Explication ===== --}}
    <p class="mt-4 text-xs text-gray-500">
        Les dettes sont calculées automatiquement à partir des commandes dont le montant payé est inférieur au total.
        Le rappel WhatsApp ouvre une conversation avec un message pré-rempli.
    </p>
@endsection