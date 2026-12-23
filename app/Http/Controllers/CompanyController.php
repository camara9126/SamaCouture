<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function edit(): View
    {
        $company = auth()->user()->company;

        return view('company.edit', compact('company'));
    }

    public function update(CompanyRequest $request): RedirectResponse
    {
        $user = $request->user();
        $company = $user->company;

        $data = $request->validated();

        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo si existe
            if ($company?->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        unset($data['logo']);

        if ($company) {
            $company->update($data);
        } else {
            $user->company()->create($data);
        }

        return redirect()->route('company.edit')->with('success', 'Entreprise mise à jour.');
    }
}