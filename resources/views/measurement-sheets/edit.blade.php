@extends('layouts.app')

@section('title', 'Fiche — ' . $measurementSheet->name)
@section('header', $measurementSheet->name)

@section('content')
    <div class="max-w-2xl space-y-6">

        {{-- ===== Infos fiche ===== --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <form method="POST" action="{{ route('measurement-sheets.update', $measurementSheet) }}"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('measurement-sheets._form')
            </form>
        </div>

        {{-- ===== Liste des mesures ===== --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900">Mesures ({{ $measurementSheet->items->count() }})</h3>
            </div>

            @if ($measurementSheet->items->isEmpty())
                <div class="px-4 py-6 text-center text-sm text-gray-500">
                    Aucune mesure pour cette fiche.
                </div>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach ($measurementSheet->items as $item)
                        <li class="px-4 py-3">
                            <form method="POST" action="{{ route('measurement-items.update', $item) }}"
                                  class="flex items-center gap-2">
                                @csrf
                                @method('PUT')

                                {{-- Label --}}
                                <input type="text" name="label" value="{{ $item->label }}"
                                       class="flex-1 min-w-0 rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       aria-label="Nom de la mesure">

                                {{-- Valeur --}}
                                <input type="text" name="value" value="{{ $item->value }}"
                                       class="w-20 rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       aria-label="Valeur">

                                {{-- Unité --}}
                                <select name="unit"
                                        class="w-16 rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        aria-label="Unité">
                                    <option value="cm" @selected($item->unit === 'cm')>cm</option>
                                    <option value="inch" @selected($item->unit === 'inch')>in</option>
                                    <option value="m" @selected($item->unit === 'm')>m</option>
                                </select>

                                {{-- Position cachée --}}
                                <input type="hidden" name="position" value="{{ $item->position }}">

                                {{-- Enregistrer --}}
                                <button type="submit"
                                        class="shrink-0 text-xs bg-indigo-50 text-indigo-700 rounded-lg px-2 py-1.5 hover:bg-indigo-100">
                                    OK
                                </button>
                            </form>

                            {{-- Supprimer --}}
                            <form method="POST" action="{{ route('measurement-items.destroy', $item) }}"
                                  class="mt-1 text-right"
                                  onsubmit="return confirm('Supprimer cette mesure ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">
                                    Supprimer
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- ===== Ajouter une mesure ===== --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Ajouter une mesure</h3>

            <form method="POST" action="{{ route('measurement-sheets.measurement-items.store', $measurementSheet) }}"
                  class="flex items-end gap-2">
                @csrf

                <div class="flex-1 min-w-0">
                    <label for="new_label" class="block text-xs font-medium text-gray-600">Nom</label>
                    <input type="text" name="label" id="new_label" required
                           placeholder="Ex: Tour de poitrine"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="w-20">
                    <label for="new_value" class="block text-xs font-medium text-gray-600">Valeur</label>
                    <input type="text" name="value" id="new_value" required
                           placeholder="92"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="w-16">
                    <label for="new_unit" class="block text-xs font-medium text-gray-600">Unité</label>
                    <select name="unit" id="new_unit"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="cm">cm</option>
                        <option value="inch">in</option>
                        <option value="m">m</option>
                    </select>
                </div>

                <button type="submit"
                        class="shrink-0 bg-indigo-600 text-white rounded-lg px-3 py-1.5 text-sm font-semibold hover:bg-indigo-700">
                    +
                </button>
            </form>

            @error('label') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            @error('value') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Retour --}}
        <div>
            <a href="{{ route('clients.show', $measurementSheet->client_id) }}"
               class="text-sm text-gray-600 hover:text-gray-900">← Retour au client</a>
        </div>
    </div>

    <!--  Agrandire l'image de la fiche en plein ecran -->
    <script>
        const image = document.getElementById('mon-image');
        const bouton = document.getElementById('btn-fullscreen');

        bouton.addEventListener('click', () => {
        if (!document.fullscreenElement) {
            image.requestFullscreen(); // Active le plein écran
        } else {
            document.exitFullscreen(); // Quitte le plein écran (ou touche Échap)
        }
        });
    </script>
@endsection