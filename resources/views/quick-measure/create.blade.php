@extends('layouts.app')

@section('title', 'Prendre les mesures')
@section('header', 'Prendre les mesures')

@section('content')
    <div class="max-w-2xl" x-data="quickMeasureForm()">

        <form method="POST" action="{{ route('quick-measure.store') }}">
            @csrf

            {{-- ===== Section 1 : Client ===== --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">1. Client</h3>

                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom complet *</label>
                        <input type="text" name="client_name" value="{{ old('client_name') }}"
                               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('client_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Téléphone *</label>
                        <input type="tel" name="client_phone" value="{{ old('client_phone') }}"
                               placeholder="+221 77 123 45 67"
                               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('client_phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- ===== Section 2 : Articles + mesures ===== --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">2. Articles & mesures</h3>

                <template x-for="(article, index) in articles" :key="index">
                    <div class="mb-4 p-3 rounded-lg bg-gray-50 border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-gray-600">Article <span x-text="index + 1"></span></span>
                            <button type="button" @click="removeArticle(index)"
                                    x-show="articles.length > 1"
                                    class="text-xs text-red-600 hover:underline">Supprimer</button>
                        </div>

                        {{-- Description + quantité + prix --}}
                        <div class="space-y-2">
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600">Description *</label>
                                    <input type="text" :name="`articles[${index}][description]`"
                                        x-model="article.description" required
                                        placeholder="Ex: Robe sur mesure"
                                        class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600">Image</label>
                                    <input type="file" :name="`articles[${index}][image_path]`"
                                        x-model="article.image_path"
                                        alt="Image de la fiche"
                                        class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <p class="mt-1 text-xs text-gray-500">Téléversez une image de la fiche.</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600">Quantité *</label>
                                    <input type="number" :name="`articles[${index}][quantity]`"
                                           x-model.number="article.quantity" min="1" required
                                           class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600">Prix unitaire (FCFA) *</label>
                                    <input type="number" :name="`articles[${index}][unit_price]`"
                                           x-model.number="article.unit_price" min="0" step="1" required
                                           class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>

                            {{-- Nom de la fiche de mesures --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-600">Nom de la fiche de mesures (optionnel)</label>
                                <input type="text" :name="`articles[${index}][sheet_name]`"
                                       x-model="article.sheet_name"
                                       placeholder="Ex: Robe, Boubou..."
                                       class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            {{-- Mesures --}}
                            <div x-show="article.sheet_name">
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-xs font-medium text-gray-600">Mesures</label>
                                    <button type="button" @click="addMeasure(index)"
                                            class="text-xs text-indigo-600 hover:underline">+ Ajouter une mesure</button>
                                </div>

                                <template x-for="(measure, mIndex) in article.measures" :key="mIndex">
                                    <div class="flex items-end gap-1.5 mb-1.5">
                                        <div class="flex-1 min-w-0">
                                            <input type="text" :name="`articles[${index}][measures][${mIndex}][label]`"
                                                   x-model="measure.label" placeholder="Ex: Tour de poitrine"
                                                   class="w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                        <div class="w-16">
                                            <input type="text" :name="`articles[${index}][measures][${mIndex}][value]`"
                                                   x-model="measure.value" placeholder="92"
                                                   class="w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                        <div class="w-16">
                                            <select :name="`articles[${index}][measures][${mIndex}][unit]`"
                                                    x-model="measure.unit"
                                                    class="w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                <option value="cm">cm</option>
                                                <option value="inch">in</option>
                                                <option value="m">m</option>
                                            </select>
                                        </div>
                                        <button type="button" @click="removeMeasure(index, mIndex)"
                                                class="shrink-0 text-red-600 p-1.5" aria-label="Supprimer la mesure">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>

                                <p x-show="article.measures.length === 0" class="text-xs text-gray-400">
                                    Aucune mesure. Cliquez sur "+ Ajouter une mesure".
                                </p>
                            </div>
                        </div>
                    </div>
                </template>

                <button type="button" @click="addArticle()"
                        class="w-full rounded-lg border border-dashed border-gray-300 px-3 py-2 text-sm text-indigo-600 hover:bg-indigo-50">
                    + Ajouter un article
                </button>

                @error('articles') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- ===== Section 3 : Actions ===== --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">3. Que faire ?</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="submit" name="action" value="order"
                            class="bg-indigo-600 text-white rounded-xl px-4 py-3 text-sm font-semibold hover:bg-indigo-700 active:bg-indigo-800">
                        Créer la commande
                    </button>
                    <button type="submit" name="action" value="client_only"
                            class="bg-white border border-gray-300 text-gray-800 rounded-xl px-4 py-3 text-sm font-semibold hover:bg-gray-50 active:bg-gray-100">
                        Enregistrer le client sans commande
                    </button>
                </div>

                <p class="mt-3 text-xs text-gray-500">
                    « Enregistrer le client sans commande » crée le client et ses fiches de mesures, sans commande.
                </p>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function quickMeasureForm() {
            return {
                articles: [{
                    description: '',
                    image_path: '',
                    quantity: 1,
                    unit_price: 0,
                    sheet_name: '',
                    measures: [],
                }],

                addArticle() {
                    this.articles.push({
                        description: '',
                        image_path: '',
                        quantity: 1,
                        unit_price: 0,
                        sheet_name: '',
                        measures: [],
                    });
                },

                removeArticle(index) {
                    this.articles.splice(index, 1);
                },

                addMeasure(articleIndex) {
                    this.articles[articleIndex].measures.push({
                        label: '',
                        value: '',
                        unit: 'cm',
                    });
                },

                removeMeasure(articleIndex, measureIndex) {
                    this.articles[articleIndex].measures.splice(measureIndex, 1);
                },
            };
        }
    </script>
    @endpush
@endsection