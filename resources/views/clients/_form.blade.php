@php
    $isEdit = isset($client);
@endphp

<div class="space-y-4">
    {{-- Nom --}}
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nom complet *</label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $client->name ?? '') }}"
               required
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Téléphone --}}
    <div>
        <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone *</label>
        <input type="tel" name="phone" id="phone"
               value="{{ old('phone', $client->phone ?? '') }}"
               required
               placeholder="+221 77 123 45 67"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Email --}}
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email (optionnel)</label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $client->email ?? '') }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Notes --}}
    <div>
        <label for="notes" class="block text-sm font-medium text-gray-700">Notes (optionnel)</label>
        <textarea name="notes" id="notes" rows="3"
                  class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $client->notes ?? '') }}</textarea>
        @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

{{-- Actions --}}
<div class="mt-6 flex items-center gap-3">
    <button type="submit"
            class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
        {{ $isEdit ? 'Mettre à jour' : 'Créer le client' }}
    </button>
    <a href="{{ $isEdit ? route('clients.show', $client) : route('clients.index') }}"
       class="text-sm text-gray-600 hover:text-gray-900">Annuler</a>
</div>