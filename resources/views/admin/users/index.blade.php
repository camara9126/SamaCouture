@extends('layouts.app')

@section('title', 'Utilisateurs')
@section('header', 'Utilisateurs')

@section('content')
    @php use App\Support\Money; @endphp

    <form method="GET" class="mb-4">
        <input type="search" name="search" value="{{ request('search') }}"
               placeholder="Rechercher (nom, email)..."
               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
    </form>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <ul class="divide-y divide-gray-100">
            @foreach ($users as $user)
                <li>
                    <a href="{{ route('admin.users.show', $user) }}"
                       class="flex items-center justify-between px-4 py-3 hover:bg-gray-50">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                        </div>
                        <div class="ml-3 text-right">
                            @php $sub = $user->company?->activeSubscription; @endphp
                            @if ($sub)
                                <span class="text-xs font-medium px-2 py-1 rounded-full
                                    {{ $sub->isPaymentDue() ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                    {{ $sub->isPaymentDue() ? 'Paiement dû' : 'Actif' }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400">Sans abonnement</span>
                            @endif
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection