@extends('layouts.app')

@section('title', 'Dépenses')
@section('header', 'Dépenses')

@section('content')
    @php use App\Support\Money; @endphp

    {{-- Recherche + bouton nouveau --}}
    <div class="flex items-center gap-3 mb-4">
        <form method="GET" action="{{ route('expenses.index') }}" class="flex-1">
            <input type="search" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher (libellé, catégorie)..."
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </form>
        <a href="{{ route('expenses.create') }}"
           class="hidden lg:inline-flex items-center gap-2 bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
            + Nouvelle dépense
        </a>
    </div>

    {{-- Total dépenses (mois en cours) --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
        <p class="text-xs text-gray-500 uppercase">Total ce mois</p>
        <p class="mt-1 text-lg font-bold text-gray-900">
            {{ Money::xof(
                \App\Models\Expense::forUser(auth()->id())
                    ->whereBetween('spent_at', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                    ->sum('amount')
            ) }}
        </p>
    </div>

    {{-- Liste --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if ($expenses->isEmpty())
            <div class="px-4 py-10 text-center text-sm text-gray-500">
                Aucune dépense enregistrée.
                <a href="{{ route('expenses.create') }}" class="text-indigo-600 hover:underline">Enregistrer une dépense</a>
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($expenses as $expense)
                    <li class="px-4 py-3">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $expense->label }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $expense->spent_at->format('d/m/Y') }}
                                    @if ($expense->category) · {{ $expense->category }} @endif
                                    @if ($expense->note) · {{ $expense->note }} @endif
                                </p>
                            </div>
                            <div class="ml-3 shrink-0 text-right">
                                <p class="text-sm font-bold text-gray-900">{{ Money::xof($expense->amount) }}</p>
                                <a href="{{ route('expenses.edit', $expense) }}"
                                   class="text-xs text-indigo-600 hover:underline">Modifier</a>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="mt-4">
        {{ $expenses->links() }}
    </div>

    {{-- Bouton flottant mobile --}}
    <a href="{{ route('expenses.create') }}"
       class="lg:hidden fixed bottom-20 right-4 z-30 w-14 h-14 rounded-full bg-indigo-600 text-white shadow-lg flex items-center justify-center active:bg-indigo-700">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
    </a>
@endsection