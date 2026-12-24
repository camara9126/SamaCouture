@php
    $isEdit = isset($order);
    $initialItems = old('items', $isEdit
        ? $order->items->map(fn ($i) => [
            'id' => $i->id,
            'description' => $i->description,
            'measurement_sheet_id' => $i->measurement_sheet_id,
            'quantity' => $i->quantity,
            'unit_price' => $i->unit_price,
        ])->all()
        : [['id' => null, 'description' => '', 'measurement_sheet_id' => null, 'quantity' => 1, 'unit_price' => 0]]
    );
    $selectedClientId = old('client_id', $order->client_id ?? request('client_id'));
@endphp

<div class="space-y-5" x-data="orderForm(@js($initialItems))">

    {{-- ===== Étape 1 : Client ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <h3 class="text-sm font-semibold text-gray-900 mb-3">1. Client</h3>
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
    </div>

    {{-- ===== Étape 2 : Articles ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <h3 class="text-sm font-semibold text-gray-900 mb-3">2. Articles</h3>

        <template x-for="(item, index) in items" :key="index">
            <div class="mb-3 p-3 rounded-lg bg-gray-50 border border-gray-200">
                <div class="flex items-start gap-2">
                    <div class="flex-1 min-w-0 space-y-2">
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Description *</label>
                            <input type="text" :name="`items[${index}][description]`"
                                   x-model="item.description" required
                                   placeholder="Ex: Robe sur mesure"
                                   class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-600">Quantité *</label>
                                <input type="number" :name="`items[${index}][quantity]`"
                                       x-model.number="item.quantity" min="1" required
                                       class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600">Prix unitaire (FCFA) *</label>
                                <input type="number" :name="`items[${index}][unit_price]`"
                                       x-model.number="item.unit_price" min="0" step="1" required
                                       class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>

                        {{-- Fiche de mesures (optionnel) --}}
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Fiche de mesures (optionnel)</label>
                            <select :name="`items[${index}][measurement_sheet_id]`"
                                    x-model="item.measurement_sheet_id"
                                    class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">— Aucune —</option>
                                {{-- Les fiches seront filtrées côté client plus tard ; en V1 on liste toutes celles du client sélectionné --}}
                                @foreach ($clients as $client)
                                    @foreach ($client->measurementSheets as $sheet)
                                        <option value="{{ $sheet->id }}">{{ $client->name }} — {{ $sheet->name }}</option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>

                        {{-- Aperçu des mesures de la fiche sélectionnée --}}
                        <template x-if="item.measurement_sheet_id">
                            <div class="mt-1 text-xs text-gray-500">
                                @foreach ($clients as $client)
                                    @foreach ($client->measurementSheets as $sheet)
                                        <template x-if="item.measurement_sheet_id == {{ $sheet->id }}">
                                            <div class="flex flex-wrap gap-1">
                                                @forelse ($sheet->items as $measure)
                                                    <span class="bg-gray-100 rounded px-1.5 py-0.5">
                                                        {{ $measure->label }} : {{ $measure->value }} {{ $measure->unit }}
                                                    </span>
                                                @empty
                                                    <span>Aucune mesure dans cette fiche.</span>
                                                @endforelse
                                            </div>
                                        </template>
                                    @endforeach
                                @endforeach
                            </div>
                        </template>
                    </div>

                    {{-- Supprimer --}}
                    <button type="button" @click="removeItem(index)"
                            x-show="items.length > 1"
                            class="shrink-0 text-red-600 hover:text-red-800 p-1"
                            aria-label="Supprimer l'article">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <p class="mt-2 text-xs text-gray-500 text-right">
                    Sous-total : <span x-text="formatXof(item.quantity * item.unit_price)"></span>
                </p>
            </div>
        </template>

        <button type="button" @click="addItem()"
                class="mt-1 w-full rounded-lg border border-dashed border-gray-300 px-3 py-2 text-sm text-indigo-600 hover:bg-indigo-50">
            + Ajouter un article
        </button>

        {{-- Total --}}
        <div class="mt-4 pt-3 border-t border-gray-200 flex items-center justify-between">
            <span class="text-sm font-medium text-gray-700">Total commande</span>
            <span class="text-base font-bold text-gray-900" x-text="formatXof(total)"></span>
        </div>

        @error('items') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- ===== Étape 3 : Livraison & notes ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <h3 class="text-sm font-semibold text-gray-900 mb-3">3. Livraison & notes</h3>

        <div class="space-y-4">
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Type de commande *</label>
                <select name="type" id="type" required
                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="sur_mesure" @selected(old('type', $order->type->value ?? 'sur_mesure') === 'sur_mesure')>Sur mesure</option>
                    <option value="pret_a_porter" @selected(old('type', $order->type->value ?? '') === 'pret_a_porter')>Prêt-à-porter</option>
                    <option value="retouche" @selected(old('type', $order->type->value ?? '') === 'retouche')>Retouche</option>
                </select>
                @error('type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="delivery_date" class="block text-sm font-medium text-gray-700">Date de livraison (optionnel)</label>
                <input type="date" name="delivery_date" id="delivery_date"
                       value="{{ old('delivery_date', isset($order) && $order->delivery_date ? $order->delivery_date->format('Y-m-d') : '') }}"
                       class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('delivery_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700">Notes (optionnel)</label>
                <textarea name="notes" id="notes" rows="3"
                          class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $order->notes ?? '') }}</textarea>
                @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3">
        <button type="submit"
                class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
            {{ $isEdit ? 'Mettre à jour' : 'Créer la commande' }}
        </button>
        <a href="{{ $isEdit ? route('orders.show', $order) : route('orders.index') }}"
           class="text-sm text-gray-600 hover:text-gray-900">Annuler</a>
    </div>
</div>

{{-- ===== Script Alpine pour le formulaire ===== --}}
@push('scripts')
<script>
function orderForm(initialItems) {
    return {
        items: initialItems,

        addItem() {
            this.items.push({
                id: null,
                description: '',
                measurement_sheet_id: null,
                quantity: 1,
                unit_price: 0,
            });
        },

        removeItem(index) {
            this.items.splice(index, 1);
        },

        get total() {
            return this.items.reduce((sum, item) => {
                return sum + (Number(item.quantity) || 0) * (Number(item.unit_price) || 0);
            }, 0);
        },

        formatXof(value) {
            return new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 })
                .format(value || 0) + ' FCFA';
        },
    };
}
</script>
@endpush