@extends('layouts.app')

@section('title', 'Clients')
@section('header', 'Clients')

@section('content')
    {{-- Barre de recherche + bouton nouveau --}}
    <div class="flex items-center gap-3 mb-4">
        <form method="GET" action="{{ route('clients.index') }}" class="flex-1">
            <div class="relative">
                <input type="search" name="search" value="{{ request('search') }}"
                       placeholder="Rechercher un client (nom, téléphone)..."
                       class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <x-icon name="users" class="w-4 h-4" />
                </span>
            </div>
        </form>
        <a href="{{ route('clients.create') }}"
           class="hidden lg:inline-flex items-center gap-2 bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
            + Nouveau client
        </a>
    </div>

    {{-- Liste --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if ($clients->isEmpty())
            <div class="px-4 py-10 text-center text-sm text-gray-500">
                Aucun client trouvé.
                <a href="{{ route('clients.create') }}" class="text-indigo-600 hover:underline">Créer un client</a>
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($clients as $client)
                    <li>
                        <a href="{{ route('clients.show', $client) }}"
                           class="flex items-center justify-between px-4 py-3 hover:bg-gray-50 active:bg-gray-100">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $client->name }}</p>
                                <p class="text-xs text-gray-500">{{ $client->phone }}</p>
                            </div>
                            <div class="ml-3 shrink-0 text-right">
                                <p class="text-xs text-gray-500">
                                    {{ $client->orders_count }} commande(s)
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $client->measurement_sheets_count }} fiche(s)
                                </p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $clients->links() }}
    </div>

    {{-- Bouton flottant mobile --}}
    <a href="{{ route('clients.create') }}"
       class="lg:hidden fixed bottom-20 right-4 z-30 w-14 h-14 rounded-full bg-indigo-600 text-white shadow-lg flex items-center justify-center active:bg-indigo-700">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
    </a>
@endsection