@extends('layouts.app')

@section('title', 'Modifier la mesure')
@section('header', 'Modifier la mesure')

@section('content')
    <div class="max-w-lg">
        <form method="POST" action="{{ route('measurement-items.update', $measurementItem) }}">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div>
                    <label for="label" class="block text-sm font-medium text-gray-700">Nom *</label>
                    <input type="text" name="label" id="label" required
                           value="{{ old('label', $measurementItem->label) }}"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('label') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="value" class="block text-sm font-medium text-gray-700">Valeur *</label>
                        <input type="text" name="value" id="value" required
                               value="{{ old('value', $measurementItem->value) }}"
                               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('value') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="unit" class="block text-sm font-medium text-gray-700">Unité *</label>
                        <select name="unit" id="unit"
                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="cm" @selected(old('unit', $measurementItem->unit) === 'cm')>cm</option>
                            <option value="inch" @selected(old('unit', $measurementItem->unit) === 'inch')>in</option>
                            <option value="m" @selected(old('unit', $measurementItem->unit) === 'm')>m</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit"
                        class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
                    Mettre à jour
                </button>
                <a href="{{ route('measurement-sheets.edit', $measurementItem->measurement_sheet_id) }}"
                   class="text-sm text-gray-600 hover:text-gray-900">Annuler</a>
            </div>
        </form>
    </div>
@endsection