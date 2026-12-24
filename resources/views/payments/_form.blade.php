@php
    $isEdit = isset($payment);
    $selectedClientId = old('client_id', $payment->client_id ?? request('client_id'));
    $selectedOrderId = old('order_id', $payment->order_id ?? request('order_id'));
@endphp

<div class="space-y-4">
    {{-- Client --}}
    <div>
        <label for="client_id" class="block text-sm font-medium text-gray-700">Client *</label>
        <select name="client_id" id="client_id" required
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">— Choisir un client —</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}" @selected($selectedClientId == $client->id)>
                    {{ $client->name }} — {{ $client->phone }}
                </option>
            @endforeach
        </select>
        @error('client_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Commande (optionnel) --}}
    <div>
        <label for="order_id" class="block text-sm font-medium text-gray-700">Commande (optionnel)</label>
        <select name="order_id" id="order_id"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">— Aucune commande —</option>
            @foreach ($clients as $client)
                @foreach ($client->orders as $order)
                    <option value="{{ $order->id }}" @selected($selectedOrderId == $order->id)>
                        {{ $client->name }} — {{ $order->reference }} ({{ \App\Support\Money::xof($order->total_amount) }})
                    </option>
                @endforeach
            @endforeach
        </select>
        @error('order_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        <p class="mt-1 text-xs text-gray-500">
            Si une commande est sélectionnée, le montant payé de la commande sera recalculé automatiquement.
        </p>
    </div>

    {{-- Montant --}}
    <div>
        <label for="amount" class="block text-sm font-medium text-gray-700">Montant (FCFA) *</label>
        <input type="number" name="amount" id="amount" required min="1" step="1"
               value="{{ old('amount', $payment->amount ?? '') }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Moyen + type --}}
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="method" class="block text-sm font-medium text-gray-700">Moyen *</label>
            <select name="method" id="method" required
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="espece" @selected(old('method', $payment->method->value ?? 'espece') === 'espece')>Espèces</option>
                <option value="wave" @selected(old('method', $payment->method->value ?? '') === 'wave')>Wave</option>
                <option value="orange_money" @selected(old('method', $payment->method->value ?? '') === 'orange_money')>Orange Money</option>
                <option value="carte" @selected(old('method', $payment->method->value ?? '') === 'carte')>Carte</option>
                <option value="virement" @selected(old('method', $payment->method->value ?? '') === 'virement')>Virement</option>
            </select>
            @error('method') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="type" class="block text-sm font-medium text-gray-700">Type *</label>
            <select name="type" id="type" required
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="acompte" @selected(old('type', $payment->type->value ?? 'acompte') === 'acompte')>Acompte</option>
                <option value="solde" @selected(old('type', $payment->type->value ?? '') === 'solde')>Solde</option>
                <option value="remboursement" @selected(old('type', $payment->type->value ?? '') === 'remboursement')>Remboursement</option>
            </select>
            @error('type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Date --}}
    <div>
        <label for="paid_at" class="block text-sm font-medium text-gray-700">Date du paiement *</label>
        <input type="datetime-local" name="paid_at" id="paid_at" required
               value="{{ old('paid_at', isset($payment) ? $payment->paid_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('paid_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Note --}}
    <div>
        <label for="note" class="block text-sm font-medium text-gray-700">Note (optionnel)</label>
        <input type="text" name="note" id="note"
               value="{{ old('note', $payment->note ?? '') }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('note') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

{{-- Actions --}}
<div class="mt-6 flex items-center gap-3">
    <button type="submit"
            class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
        {{ $isEdit ? 'Mettre à jour' : 'Enregistrer le paiement' }}
    </button>
    <a href="{{ $isEdit ? route('clients.show', $payment->client_id) : route('payments.index') }}"
       class="text-sm text-gray-600 hover:text-gray-900">Annuler</a>
</div>