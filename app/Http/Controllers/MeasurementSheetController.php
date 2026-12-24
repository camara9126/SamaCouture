<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMeasurementSheetRequest;
use App\Http\Requests\UpdateMeasurementSheetRequest;
use App\Models\Client;
use App\Models\MeasurementSheet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;


class MeasurementSheetController extends Controller
{
    public function create(Client $client): View
    {
        Gate::authorize('update', $client);

        return view('measurement-sheets.create', compact('client'));
    }

    public function store(StoreMeasurementSheetRequest $request, Client $client): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')
                ->store("measurement-sheets/{$client->id}", 'public');
        }
        unset($data['image']);

        $sheet = $client->measurementSheets()->create($data);

        return redirect()->route('clients.show', $client)
            ->with('success', 'Fiche de mesures créée.');
    }

    public function edit(MeasurementSheet $measurementSheet): View
    {
       Gate::authorize('update',  $measurementSheet);

        $measurementSheet->load(['client', 'items']);

        return view('measurement-sheets.edit', compact('measurementSheet'));
    }

    public function update(UpdateMeasurementSheetRequest $request, MeasurementSheet $measurementSheet): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($measurementSheet->image_path) {
                Storage::disk('public')->delete($measurementSheet->image_path);
            }
            $data['image_path'] = $request->file('image')
                ->store("measurement-sheets/{$measurementSheet->client_id}", 'public');
        }
        unset($data['image']);

        $measurementSheet->update($data);

        return redirect()->route('clients.show', $measurementSheet->client_id)
            ->with('success', 'Fiche de mesures mise à jour.');
    }

    public function destroy(MeasurementSheet $measurementSheet): RedirectResponse
    {
       Gate::authorize('delete', $measurementSheet);

        $clientId = $measurementSheet->client_id;

        if ($measurementSheet->image_path) {
            Storage::disk('public')->delete($measurementSheet->image_path);
        }

        $measurementSheet->delete();

        return redirect()->route('clients.show', $clientId)
            ->with('success', 'Fiche de mesures supprimée.');
    }
}