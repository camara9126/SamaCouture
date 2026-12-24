@php
    $isEdit = isset($expense);
@endphp

<div class="space-y-4">
    {{-- Libellé --}}
    <div>
        <label for="label" class="block text-sm font-medium text-gray-700">Libellé *</label>
        <input type="text" name="label" id="label" required
               value="{{ old('label', $expense->label ?? '') }}"
               placeholder="Ex: Achat tissu, Électricité..."
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('label') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Montant --}}
    <div>
        <label for="amount" class="block text-sm font-medium text-gray-700">Montant (FCFA) *</label>
        <input type="number" name="amount" id="amount" required min="0.01" step="1"
               value="{{ old('amount', $expense->amount ?? '') }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Catégorie --}}
    <div>
        <label for="category" class="block text-sm font-medium text-gray-700">Catégorie (optionnel)</label>
        <input type="text" name="category" id="category"
               value="{{ old('category', $expense->category ?? '') }}"
               placeholder="Ex: Tissu, Atelier, Transport..."
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Date --}}
    <div>
        <label for="spent_at" class="block text-sm font-medium text-gray-700">Date *</label>
        <input type="date" name="spent_at" id="spent_at" required
               value="{{ old('spent_at', isset($expense) ? $expense->spent_at->format('Y-m-d') : now()->format('Y-m-d')) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('spent_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Note --}}
    <div>
        <label for="note" class="block text-sm font-medium text-gray-700">Note (optionnel)</label>
        <input type="text" name="note" id="note"
               value="{{ old('note', $expense->note ?? '') }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('note') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

{{-- Actions --}}
<div class="mt-6 flex items-center gap-3">
    <button type="submit"
            class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
        {{ $isEdit ? 'Mettre à jour' : 'Enregistrer la dépense' }}
    </button>
    <a href="{{ route('expenses.index') }}"
       class="text-sm text-gray-600 hover:text-gray-900">Annuler</a>
</div>