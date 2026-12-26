@php
    $isEdit = isset($measurementSheet);
@endphp

<div class="space-y-4">
    {{-- Nom de la fiche --}}
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nom de la fiche *</label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $measurementSheet->name ?? '') }}"
               required
               placeholder="Ex: Voile, Gezner, Wax..."
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Image --}}
    <div>
        <label for="image" class="block text-sm font-medium text-gray-700">Image (optionnel)</label>

        @if ($isEdit && $measurementSheet->image_path)
            <div class="mt-2 mb-2">
                <button id="btn-fullscreen">
                    <img src="{{ $measurementSheet->imageUrl() }}" id="mon-image"
                        alt="Image de la fiche"
                        class="w-32 h-32 object-cover rounded-lg border border-gray-200">
                </button>
                <p class="mt-1 text-xs text-gray-500">Image actuelle. Téléversez-en une nouvelle pour la remplacer.</p>
            </div>
        @endif

        <input type="file" name="image" id="image" accept="image/*"
               class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

{{-- Actions --}}
<div class="mt-6 flex items-center gap-3">
    <button type="submit"
            class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
        {{ $isEdit ? 'Mettre à jour' : 'Créer la fiche' }}
    </button>
    <a href="{{ $isEdit ? route('clients.show', $measurementSheet->client_id) : route('clients.show', $client) }}"
       class="text-sm text-gray-600 hover:text-gray-900">Annuler</a>
</div>

