<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'utilisateur ne peut modifier que sa propre entreprise
        $company = $this->user()->company;

        return $company === null || $this->user()->can('update', $company);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'country_code' => ['required', 'string', 'max:5', 'regex:/^[0-9]+$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de l\'entreprise est obligatoire.',
            'phone.required' => 'Le téléphone est obligatoire.',
            'country_code.required' => 'L\'indicatif pays est obligatoire.',
            'country_code.regex' => 'L\'indicatif pays ne doit contenir que des chiffres.',
            'logo.image' => 'Le logo doit être une image.',
            'logo.mimes' => 'Le logo doit être au format jpg, jpeg, png ou webp.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
        ];
    }
}