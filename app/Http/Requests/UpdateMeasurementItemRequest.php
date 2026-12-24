<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMeasurementItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('measurement_item');

        return $item && $item->sheet->client->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'string', 'max:50'],
            'unit' => ['required', 'string', 'in:cm,inch,m'],
            'position' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Le nom de la mesure est obligatoire.',
            'value.required' => 'La valeur de la mesure est obligatoire.',
            'unit.in' => 'L\'unité doit être cm, inch ou m.',
        ];
    }
}