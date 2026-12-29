@extends('layouts.app')

@section('title', 'Demandes d\'abonnement')
@section('header', 'Demandes d\'abonnement')

@section('content')
    @php use App\Support\Money; @endphp

    {{-- Filtres statut --}}
    <div class="flex gap-2 overflow-x-auto pb-2 mb-3 -mx-4 px-4 lg:mx-0 lg:px-0">
        @php
            $statuses = [
                '' => 'Toutes',
                'pending' => 'En attente',
                'approved' => 'Validées',
                'rejected' => 'Rejetées',
            ];
        @endphp
        @foreach ($statuses as $value => $label)
            <a href="{{ route('admin.subscriptions.index', array_filter(['status' => $value])) }}"
               class="shrink-0 px-3 py-1.5 rounded-full text-xs font-medium border transition
                      {{ request('status', '') === $value
                          ? 'bg-indigo-600 text-white border-indigo-600'
                          : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Liste --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if ($requests->isEmpty())
            <div class="px-4 py-10 text-center text-sm text-gray-500">
                Aucune demande.
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($requests as $req)
                    <li>
                        <a href="{{ route('admin.subscriptions.show', $req) }}"
                           class="flex items-center justify-between px-4 py-3 hover:bg-gray-50">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $req->subscription->company->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $req->subscription->company->user->name }} ·
                                    {{ Money::xof($req->amount) }} · {{ $req->method }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $req->created_at->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                            <span class="ml-3 shrink-0 text-xs font-medium px-2 py-1 rounded-full
                                {{ $req->status === 'pending' ? 'bg-orange-100 text-orange-700' : '' }}
                                {{ $req->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $req->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ $req->status === 'pending' ? 'En attente' : '' }}
                                {{ $req->status === 'approved' ? 'Validée' : '' }}
                                {{ $req->status === 'rejected' ? 'Rejetée' : '' }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="mt-4">{{ $requests->links() }}</div>
@endsection