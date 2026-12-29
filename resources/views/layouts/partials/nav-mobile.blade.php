@php
    $items = [
        ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Accueil', 'icon' => 'home'],
        ['route' => 'clients.index', 'match' => 'clients.*', 'label' => 'Clients', 'icon' => 'users'],
        ['route' => 'orders.index', 'match' => 'orders.*', 'label' => 'Commandes', 'icon' => 'scissors'],
        ['route' => 'debts.index', 'match' => 'debts.*', 'label' => 'Dettes', 'icon' => 'cash'],
        ['route' => 'expenses.index', 'match' => 'expenses.*', 'label' => 'Dépenses', 'icon' => 'receipt'],
    ];
@endphp

<div class="grid grid-cols-5 h-16">
    @foreach ($items as $item)
        @php $active = request()->routeIs($item['match']); @endphp
        @unless (auth()->user()->isAdmin())
            <a href="{{ route($item['route']) }}"
            class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-medium transition
                    {{ $active ? 'text-indigo-600' : 'text-gray-500 hover:text-gray-800' }}">
                <x-icon :name="$item['icon']" class="w-5 h-5" />
                <span>{{ $item['label'] }}</span>
            </a>
        @endunless
    @endforeach
</div>