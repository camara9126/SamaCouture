@extends('layouts.app')

@section('title', 'Administration')
@section('header', 'Administration')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase">Utilisateurs</p>
            <p class="mt-1 text-xl font-bold text-gray-900">
                <a href="{{ route('admin.users.index') }}">{{ $stats['users_count'] }}</a>
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase">Entreprises</p>
            <p class="mt-1 text-xl font-bold text-gray-900">
                <a href="">{{ $stats['companies_count'] }}</a>
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase">Abonnements actifs</p>
            <p class="mt-1 text-xl font-bold text-green-600">
                <a href="{{ route('admin.subscriptions.index') }}">{{ $stats['active_subscriptions'] }}</a>
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase">Demandes en attente</p>
            <p class="mt-1 text-xl font-bold text-orange-600">{{ $stats['pending_requests'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase">Commandes</p>
            <p class="mt-1 text-xl font-bold text-gray-900">{{ $stats['orders_count'] }}</p>
        </div>
    </div>

    {{-- Dernières demandes en attente --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-900">Dernières demandes en attente</h2>
            <a href="{{ route('admin.subscriptions.index', ['status' => 'pending']) }}"
               class="text-xs text-indigo-600 hover:underline">Tout voir</a>
        </div>

        @if ($pendingRequests->isEmpty())
            <div class="px-4 py-6 text-center text-sm text-gray-500">Aucune demande en attente.</div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($pendingRequests as $req)
                    <li>
                        <a href="{{ route('admin.subscriptions.show', $req) }}"
                           class="flex items-center justify-between px-4 py-3 hover:bg-gray-50">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $req->subscription->company->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $req->subscription->company->user->name }} ·
                                    {{ \App\Support\Money::xof($req->amount) }} · {{ $req->method }}
                                </p>
                            </div>
                            <span class="text-xs text-orange-600 font-medium">En attente</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection