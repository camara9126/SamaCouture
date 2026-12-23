<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMeasurementSheetRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Le client parent doit appartenir à l'utilisateur
        $client = $this->route('client');

        return $client && $client->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'image_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la fiche (ex: Robe, Boubou) est obligatoire.',
            'image_path.image' => 'Le fichier doit être une image.',
            'image_path.mimes' => 'L\'image doit être au format jpg, jpeg, png ou webp.',
            'image_path.max' => 'L\'image ne doit pas dépasser 4 Mo.',
        ];
    }
}