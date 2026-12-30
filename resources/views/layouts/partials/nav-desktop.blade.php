<div class="flex flex-col h-full">
    {{-- Logo / entreprise --}}
    <div class="h-16 flex items-center px-6 border-b border-gray-200">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            @if (auth()->user()->company?->logo_path)
                <img src="{{ asset('storage/' . auth()->user()->company->logo_path) }}"
                     alt="Logo" class="w-8 h-8 rounded object-cover">
            @endif
            <span class="font-bold text-gray-900 truncate">
                {{ auth()->user()->company?->name ?? 'SamaCouture' }}
            </span>
        </a>
    </div>

    {{-- Liens principaux --}}
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        @php
            $links = [
                ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Tableau de bord', 'icon' => 'home'],
                ['route' => 'clients.index', 'match' => 'clients.*', 'label' => 'Clients', 'icon' => 'users'],
                ['route' => 'orders.index', 'match' => 'orders.*', 'label' => 'Commandes', 'icon' => 'scissors'],
                ['route' => 'payments.index', 'match' => 'payments.*', 'label' => 'Paiements', 'icon' => 'cash'],
                ['route' => 'debts.index', 'match' => 'debts.*', 'label' => 'Dettes', 'icon' => 'exclamation'],
                ['route' => 'expenses.index', 'match' => 'expenses.*', 'label' => 'Dépenses', 'icon' => 'receipt'],
            ];
        @endphp

        @foreach ($links as $link)
            @php $active = request()->routeIs($link['match']); @endphp
            @unless (auth()->user()->isAdmin())
                <a href="{{ route($link['route']) }}"
                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                        {{ $active ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    <x-icon :name="$link['icon']" class="w-5 h-5" />
                    <span>{{ $link['label'] }}</span>
                </a>
                
            @endunless
        @endforeach
        <a href="{{ route('assistance.index') }}"
        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                {{ request()->routeIs('assistance.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <x-icon name="cog" class="w-5 h-5" />
            <span>Assistance</span>
        </a>
        @if (auth()->user()->isAdmin())
            <div class="px-3 pt-3 pb-1">
                <p class="text-xs font-semibold text-gray-400 uppercase">Administration</p>
            </div>
            <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('admin.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                <x-icon name="cog" class="w-5 h-5" />
                <span>Espace admin</span>
            </a>
        @endif
    </nav>

    {{-- Bas de sidebar --}}
    <div class="border-t border-gray-200 p-3 space-y-1">
        <a href="{{ route('company.edit') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-gray-100">
            <x-icon name="cog" class="w-5 h-5" />
            <span>Mon entreprise</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-gray-100">
                <x-icon name="logout" class="w-5 h-5" />
                <span>Déconnexion</span>
            </button>
        </form>
    </div>
</div>