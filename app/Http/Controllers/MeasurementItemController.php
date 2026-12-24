<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMeasurementItemRequest;
use App\Http\Requests\UpdateMeasurementItemRequest;
use App\Models\MeasurementItem;
use App\Models\MeasurementSheet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;


class MeasurementItemController extends Controller
{
    public function store(StoreMeasurementItemRequest $request, MeasurementSheet $measurementSheet): RedirectResponse
    {
        $data = $request->validated();
        $data['position'] = $data['position'] ?? ($measurementSheet->items()->max('position') + 1);

        $measurementSheet->items()->create($data);

        return redirect()->route('measurement-sheets.edit', $measurementSheet)
            ->with('success', 'Mesure ajoutée.');
    }

    public function update(UpdateMeasurementItemRequest $request, MeasurementItem $measurementItem): RedirectResponse
    {
        $measurementItem->update($request->validated());

        return redirect()->route('measurement-sheets.edit', $measurementItem->measurement_sheet_id)
            ->with('success', 'Mesure mise à jour.');
    }

    public function destroy(MeasurementItem $measurementItem): RedirectResponse
    {
        Gate::authorize('update', $measurementItem->sheet);

        $sheetId = $measurementItem->measurement_sheet_id;
        $measurementItem->delete();

        return redirect()->route('measurement-sheets.edit', $sheetId)
            ->with('success', 'Mesure supprimée.');
    }
}